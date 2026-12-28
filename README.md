# SubUrban Store

A car and motorcycle online store with a separate administration panel. Two applications, written in **Java** and **PHP**, share one **MariaDB** database.

I built it on my own as university web development coursework (2024–25) and later revisited it to fix security issues. The user interface is in Spanish.

## Features

**Store (Java, Jakarta Servlets and JSP)**
- Catalogue with category filter, search and pagination
- Shopping cart with server-side stock and price checks
- Sign up, log in and edit your profile
- Place orders, see your order history and cancel pending orders

**Admin panel (PHP)**
- Create, edit and delete products
- Filter orders by customer, product or date, and change their status
- Manage users, roles and account status

## Screenshots

### Product catalogue

![Product catalogue](docs/screenshots/catalogue.jpg)

### Shopping cart

![Shopping cart](docs/screenshots/cart.jpg)

### Checkout

![Checkout](docs/screenshots/checkout.jpg)

### Order confirmation

![Order confirmation](docs/screenshots/confirmation.jpg)

### Admin panel: orders

![Admin panel: orders](docs/screenshots/admin-orders.jpg)

### Admin panel: products

![Admin panel: products](docs/screenshots/admin-products.jpg)

## Architecture

```mermaid
flowchart LR
    C[Customer] --> S[Store<br/>Java Servlets / JSP<br/>Tomcat]
    A[Administrator] --> P[Admin panel<br/>PHP]
    S --> D[(MariaDB)]
    P --> D
```

## Security

| Area | Approach |
|---|---|
| Passwords | bcrypt, verifiable from both Java and PHP |
| SQL injection | Prepared statements for user input |
| Access control | Admin pages require a session; state-changing actions accept only POST; `SameSite=Strict` cookie |
| CSRF | `SameSite=Strict` session cookies; the store also rejects cross-origin POST requests |
| Order integrity | Prices are read from the database, and stock is updated inside transactions, including when an order is cancelled |
| User data | A customer can only edit their own profile |
| Output | Server-rendered data is HTML-escaped |
| Configuration | Database credentials come from environment variables |

## Quick start with Docker

With [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed, run this in the project folder:

```bash
docker compose up --build
```

- Store: <http://localhost:8080/suburban-store/>
- Admin panel: <http://localhost:8000/>

Log in with the demo accounts below. Stop it with `Ctrl+C`. To reset the database, run `docker compose down -v`.

## Running it without Docker

Requirements: JDK 21, Maven, Apache Tomcat 10.1, PHP 8 with `mysqli`, and MariaDB.

### 1. Database

The script creates the `suburban` database. **It drops and recreates the tables**, so do not run it over data you want to keep.

```sql
-- From the MariaDB console, in the repository folder
SOURCE database/schema.sql;
CREATE USER 'suburban'@'localhost' IDENTIFIED BY 'choose-a-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON suburban.* TO 'suburban'@'localhost';
```

### 2. Environment variables

| Variable | Default |
|---|---|
| `DB_HOST` | `localhost` |
| `DB_NAME` | `suburban` |
| `DB_USER` | `suburban` |
| `DB_PASSWORD` | empty |

### 3. Store

```bash
cd tienda-java
mvn package
```

Copy `target/suburban-store.war` to Tomcat's `webapps` folder. Set `DB_PASSWORD` in the environment Tomcat starts from (for example in `bin/setenv.sh` or `bin\setenv.bat`), start Tomcat and open <http://localhost:8080/suburban-store/>.

### 4. Admin panel

```bash
cd admin-php
# Linux / macOS
DB_PASSWORD=choose-a-password php -S localhost:8000
# Windows PowerShell
$env:DB_PASSWORD="choose-a-password"; php -S localhost:8000
```

Open <http://localhost:8000/>.

### Demo accounts

Fictitious accounts for local testing only.

| Application | User | Password |
|---|---|---|
| Admin panel | `admin` | `demo-admin-2025` |
| Store | `cliente` | `demo-cliente-2025` |

## Known limitations

- There are no automated tests yet.
- Product and banner pictures are linked from third-party websites (not owned by this project) and may stop loading. The ones listed under Photo credits come from Wikimedia Commons.

## Photo credits

These product photos come from Wikimedia Commons. Author and licence are listed on each file page.

- Mercedes G-Wagon: [2019 Mercedes-AMG G 63.jpg](https://commons.wikimedia.org/wiki/File:2019_Mercedes-AMG_G_63.jpg)
- Audi R8 V10 Plus: [2018 Audi R8 Coupe V10 plus Front.jpg](https://commons.wikimedia.org/wiki/File:2018_Audi_R8_Coupe_V10_plus_Front.jpg)
- BMW M4 Coupé: [BMW M4 CSL Coupé (G82, 2022) (52569510658).jpg](https://commons.wikimedia.org/wiki/File:BMW_M4_CSL_Coup%C3%A9_%28G82%2C_2022%29_%2852569510658%29.jpg)
- BMW X4 M40i: [BMW X4 M (G02) FL 1X7A0310.jpg](https://commons.wikimedia.org/wiki/File:BMW_X4_M_%28G02%29_FL_1X7A0310.jpg)
- Aston Martin DBX707: [Aston Martin DBX707 AMR23 Edition IMG 0007.jpg](https://commons.wikimedia.org/wiki/File:Aston_Martin_DBX707_AMR23_Edition_IMG_0007.jpg)
- Ferrari 488 Spider: [Ferrari 488 Spider 7.jpg](https://commons.wikimedia.org/wiki/File:Ferrari_488_Spider_7.jpg)
- Yamaha R1M: [2015 Yamaha YZF-R1M.JPG](https://commons.wikimedia.org/wiki/File:2015_Yamaha_YZF-R1M.JPG), Dennis Bratland, CC BY-SA 4.0
- Aprilia RSV4: [2024 Aprilia RSV4.jpg](https://commons.wikimedia.org/wiki/File:2024_Aprilia_RSV4.jpg), Calreyn88, CC0
- Honda CBR1000RR-R Fireblade: [2024 Honda CBR1000RR-R Fireblade SP.jpg](https://commons.wikimedia.org/wiki/File:2024_Honda_CBR1000RR-R_Fireblade_SP.jpg), Chanokchon, CC BY-SA 4.0

## Project structure

```
admin-php/     PHP admin panel
tienda-java/   Java online store (Maven)
database/      MariaDB schema and demo data
```
