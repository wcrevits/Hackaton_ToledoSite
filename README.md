# 🎣 Phishing Awareness Demonstration Platform  
### School Hackathon – Cybersecurity Sensibilization Project

---

## ⚠️ Disclaimer

This project was developed exclusively for a **school hackathon** to demonstrate how phishing websites operate and to raise awareness about online security risks.

- ❗ No real credentials are stored  
- ❗ No personal data is collected  
- ❗ The only stored data is a numeric counter (`data.txt`)  
- ❗ This project must only be deployed in a controlled educational environment  

This project is strictly for **educational and awareness purposes**.

---

## 📌 Project Overview

This platform simulates a phishing website to demonstrate:

- How attackers replicate login pages
- How deceptive domains can trick users
- Why users must verify URLs carefully
- The importance of cybersecurity awareness

When a visitor interacts with the demo:

1. The counter in `data.txt` increases  
2. No credentials or personal data are saved  
3. `/dashboard.php` displays the total interaction count  

---

## 🏗️ Infrastructure Overview

| Component        | Technology Used |
|------------------|----------------|
| Server           | Ubuntu (Cloud VM) |
| Web Server       | Apache2 |
| Backend          | PHP |
| Domain Registrar | Combell |
| Domain           | `vives.toled0.be` |
| Data Storage     | `data.txt` (counter only) |

The site automatically loads `index.php` when visiting:

```
http://vives.toled0.be
```

---

## ☁️ Server Setup (Ubuntu + Apache2)

### 1️⃣ Provision Ubuntu Server

- Deploy Ubuntu Server (22.04 LTS recommended)
- Open ports:
  - `22` (SSH)
  - `80` (HTTP)
  - `443` (HTTPS – recommended)

---

### 2️⃣ Install Required Packages

```bash
sudo apt update
sudo apt upgrade -y
sudo apt install apache2 php libapache2-mod-php -y
```

Verify Apache:

```bash
sudo systemctl status apache2
```

---

### 3️⃣ Configure Apache Virtual Host

Create configuration file:

```bash
sudo nano /etc/apache2/sites-available/vives.toled0.be.conf
```

Example configuration:

```apache
<VirtualHost *:80>
    ServerName vives.toled0.be
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/vives.toled0.be

    <Directory /var/www/vives.toled0.be>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

Enable site:

```bash
sudo a2ensite vives.toled0.be.conf
sudo systemctl reload apache2
```

---

### 4️⃣ Deploy Website Files

Create project directory:

```bash
sudo mkdir /var/www/vives.toled0.be
sudo chown -R www-data:www-data /var/www/vives.toled0.be
```

Upload:

- `index.php`
- `dashboard.php`
- `data.txt`

Set permissions:

```bash
sudo chmod 664 data.txt
```

Ensure Apache has write access to `data.txt`.

---

## 📊 Counter Mechanism

- `data.txt` contains a single integer.
- Each simulated interaction increments the value.
- `dashboard.php` reads and displays the total.

Example `data.txt`:

```
42
```

---

## 🌍 Domain Configuration (Combell)

1. Register domain via **Combell**
2. Configure DNS A record:

```
Type: A
Host: @
Value: <your-server-public-ip>
```

3. Wait for DNS propagation.

---

## 🔐 Basic Security Configuration

Enable firewall:

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Apache Full'
sudo ufw enable
```

(Optional) Enable HTTPS:

```bash
sudo apt install certbot python3-certbot-apache
sudo certbot --apache
```

---

## 📈 Dashboard Access

Access the awareness dashboard:

```
http://vives.toled0.be/dashboard.php
```

The dashboard displays:

- Total number of simulated phishing interactions
- No IP storage
- No credential storage
- No personal data logging

---

## 🎓 Educational Objectives

This project helps demonstrate:

- How realistic phishing pages can look
- Why URL verification is critical
- The risks of entering credentials without checking domains
- The importance of cybersecurity awareness training

After interaction, users are informed that this was a **phishing awareness simulation**.

---

## 👥 Authors

Developed for a cybersecurity school hackathon  
Focused on digital awareness and responsible online behavior

---

## 📜 License

This project is intended for educational use only.  
Do not deploy in production or use for malicious purposes.