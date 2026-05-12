import os
from openai import OpenAI

client = OpenAI(
  api_key=os.environ.get("OPENAI_API_KEY")
)

try:
  response = client.chat.completions.create(
    model="gpt-3.5-turbo",
    messages=[{"role": "user", "content": "write a haiku about ai"}]
  )
  print(response.choices[0].message.content)
except Exception as e:
  print(f"Error: {e}")
