CREATE TABLE IF NOT EXISTS faq_training_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    text TEXT NOT NULL,
    label VARCHAR(255) NOT NULL
);

-- Insert sample data as per the labels mentioned by the user
INSERT IGNORE INTO faq_training_data (id, text, label) VALUES
(1, 'Bagaimana cara reset password SSO saya?', 'reset_password'),
(2, 'Saya tidak bisa login ke aplikasi.', 'login_issue'),
(3, 'Tampilan aplikasi blank putih.', 'blank_page'),
(4, 'VPN tidak bisa connect.', 'vpn_issue'),
(5, 'Email saya penuh.', 'email_issue'),
(6, 'Internet kantor mati.', 'network_issue'),
(7, 'Akun saya terkunci.', 'account_locked'),
(8, 'Tolong install Microsoft Office.', 'software_install'),
(9, 'Printer tidak bisa mencetak.', 'printer_issue'),
(10, 'Saya butuh akses ke sistem ERP.', 'access_request');
