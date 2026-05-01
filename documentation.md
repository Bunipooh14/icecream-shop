# Ice Cream Delights - System Documentation

## 1. Project Overview
**Ice Cream Delights** is a complete, simple but functional Ice Cream Shop Website System built with PHP and MySQL. It allows users to browse delicious ice cream flavors, manage a shopping cart, and place orders without requiring a login. It also features an administrative dashboard for managing products and monitoring sales.

## 2. Technology Stack
- **Frontend:** HTML5, CSS3 (Custom Pastel Theme), JavaScript
- **Backend:** PHP (PDO for database security)
- **Database:** MySQL
- **Environment:** Optimized for XAMPP (localhost)

## 3. Database Schema (icecream_db)
The system applies normalization (1NF, 2NF, 3NF) across the following tables:
- **users:** Stores customer and admin accounts.
- **products:** Stores ice cream flavor details (name, price, image).
- **orders:** Stores customer checkout information and total amounts.
- **order_items:** Stores the specific items associated with each order.

## 4. Entity Relationship Diagram (ERD)
![ERD](erd.png)

## 5. System Flowchart
![Flowchart](flowchart.png)

## 6. Data Flow Diagram (DFD)
![DFD](dfd.png)

## 7. Credits
- Nicole Avery Caidas
- Rey John Cabaddu
- Elaine Grace De Leon
- Reiden Illana
