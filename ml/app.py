from flask import Flask, request, jsonify, Response
import mysql.connector
import sys
import os
import json
import threading
from openai import OpenAI

app = Flask(__name__)

client = OpenAI(
    api_key="AIzaSyBYfLKYbsPq79BRz8mdPg-4X23roWiXoy0",
    base_url="https://generativelanguage.googleapis.com/v1beta/openai/"
)

def get_db_connection():
    return mysql.connector.connect(
        host=os.getenv('DB_HOST', 'mariadb'),
        user=os.getenv('DB_USER', 'faq_user'),
        password=os.getenv('DB_PASS', 'faq_pass'),
        database=os.getenv('DB_NAME', 'faq_db'),
        port=os.getenv('DB_PORT', 3306)
    )

@app.route('/predict', methods=['POST'])
def predict():
    data = request.json
    if not data or 'query' not in data:
        return jsonify({'error': 'No query provided'}), 400
    
    query = data['query']
    
    try:
        response = client.chat.completions.create(
            model="gemini-2.5-flash",
            messages=[
                {"role": "system", "content": "Anda adalah asisten IT Support yang membantu. Berikan jawaban yang singkat, jelas, dan solutif berbahasa Indonesia."},
                {"role": "user", "content": query}
            ],
            stream=True
        )
        
        def generate():
            full_response = ""
            try:
                for chunk in response:
                    if chunk.choices[0].delta.content is not None:
                        content = chunk.choices[0].delta.content
                        full_response += content
                        yield f"data: {json.dumps(content)}\n\n"
            except Exception as e:
                print(f"Stream error: {e}", file=sys.stderr)
                yield f"data: \"[ERROR]\"\n\n"
            finally:
                yield "data: \"[DONE]\"\n\n"
                # Simpan ke DB secara background agar stream bisa langsung ditutup
                def save_to_db(q):
                    try:
                        conn = get_db_connection()
                        cursor = conn.cursor()
                        cursor.execute(
                            "INSERT INTO faq_training_data (text, label) VALUES (%s, %s)",
                            (q, 'gemini')
                        )
                        conn.commit()
                        cursor.close()
                        conn.close()
                    except Exception as e:
                        print(f"Gagal menyimpan ke database: {e}", file=sys.stderr)
                
                threading.Thread(target=save_to_db, args=(query,)).start()

        return Response(generate(), mimetype='text/event-stream')

    except Exception as e:
        print(f"OpenAI error: {e}", file=sys.stderr)
        return jsonify({'error': 'Maaf, terjadi kesalahan saat menghubungi asisten AI.'}), 500

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)