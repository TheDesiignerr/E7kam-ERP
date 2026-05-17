-- Database
CREATE DATABASE E7kamDB
    CHARACTER SET = utf8mb4
    COLLATE = utf8mb4_unicode_ci;
USE E7kamDB;

-- Tables
CREATE TABLE users(
    id INT UNSIGNED AUTO_INCREMENT NOT NULL PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    phone VARCHAR(12) NOT NULL,
    passphrase VARCHAR(255) NOT NULL,
    created_at DATE DEFAULT CURRENT_TIMESTAMP NOT NULL
)ENGINE=InnoDB;

CREATE TABLE products(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_author INT UNSIGNED NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_cost DECIMAL(10,2) DEFAULT 0 NOT NULL,
    product_price DECIMAL(10,2) DEFAULT 0 NOT NULL,
    product_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    product_barcode BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATE DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_author) REFERENCES users(id) 
        ON UPDATE CASCADE 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE purchases(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    purchase_author INT UNSIGNED NOT NULL,
    purchase_name VARCHAR(255) NOT NULL,
    purchase_cost DECIMAL(10,2) NOT NULL DEFAULT 0,
    purchase_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATE DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (purchase_author) REFERENCES users(id) 
        ON UPDATE CASCADE 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE sales(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sale_author INT UNSIGNED NOT NULL,
    sale_name VARCHAR(255) NOT NULL,
    sale_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    sale_quantity INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATE DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sale_author) REFERENCES users(id) 
        ON UPDATE CASCADE 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE customers(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_author INT UNSIGNED NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(12) NOT NULL,
    customer_email VARCHAR(255) NOT NULL DEFAULT 'DATA HAS NOT BEEN SUBMITTED',
    customer_address VARCHAR(255) NOT NULL DEFAULT 'DATA HAS NOT BEEN SUBMITTED',
    created_at DATE DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_author) REFERENCES users(id) 
        ON UPDATE CASCADE 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE vendors(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    vendor_author INT UNSIGNED NOT NULL,
    vendor_name VARCHAR(255) NOT NULL,
    vendor_phone VARCHAR(12) NOT NULL,
    vendor_product VARCHAR(255) NOT NULL DEFAULT 'DATA HAS NOT BEEN SUBMITTED',
    vendor_company VARCHAR(255) NOT NULL DEFAULT 'DATA HAS NOT BEEN SUBMITTED',
    created_at DATE DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_author) REFERENCES users(id) 
        ON UPDATE CASCADE 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE employees(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_author INT UNSIGNED NOT NULL,
    employee_name VARCHAR(255) NOT NULL,
    employee_phone VARCHAR(12) NOT NULL,
    employee_passphrase VARCHAR(255) NOT NULL,
    created_at DATE DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_author) REFERENCES users(id) 
        ON UPDATE CASCADE 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE employee_permissions(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id INT UNSIGNED NOT NULL,

    -- VIEW PERMISSIONS
    view_dashboard TINYINT(1) NOT NULL DEFAULT 0,
    view_inventory TINYINT(1) NOT NULL DEFAULT 0,
    view_sales TINYINT(1) NOT NULL DEFAULT 0,
    view_purchases TINYINT(1) NOT NULL DEFAULT 0,
    view_reports TINYINT(1) NOT NULL DEFAULT 0,
    view_customers TINYINT(1) NOT NULL DEFAULT 0,
    view_vendors TINYINT(1) NOT NULL DEFAULT 0,

    -- WRITE/READ/DELETE PERMISSONS
    add_product TINYINT(1) NOT NULL DEFAULT 0,
    edit_product TINYINT(1) NOT NULL DEFAULT 0,
    drop_product TINYINT(1) NOT NULL DEFAULT 0,

    add_vendor TINYINT(1) NOT NULL DEFAULT 0,
    edit_vendor TINYINT(1) NOT NULL DEFAULT 0,
    drop_vendor TINYINT(1) NOT NULL DEFAULT 0,

    add_customer TINYINT(1) NOT NULL DEFAULT 0,
    edit_customer TINYINT(1) NOT NULL DEFAULT 0,
    drop_customer TINYINT(1) NOT NULL DEFAULT 0,

    add_sale TINYINT(1) NOT NULL DEFAULT 0,
    drop_sale TINYINT(1) NOT NULL DEFAULT 0,

    add_purchase TINYINT(1) NOT NULL DEFAULT 0,
    drop_purchase TINYINT(1) NOT NULL DEFAULT 0,

    created_at DATE DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (employee_id),
    FOREIGN KEY (employee_id) REFERENCES employees(id) 
        ON UPDATE CASCADE 
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE audit_logs(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    audit_author VARCHAR(255) NOT NULL,
    audit_content VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP NOT NULL
) ENGINE=InnoDB;

-- Inserts
-- Password is admin
-- Password hash - Bcrypt
-- Password hash cost factor - 12
INSERT INTO users(username, phone, passphrase) VALUES('Admin','00000000000','$2y$12$Wb7.wogFVhu.Tn18alS4nuY01bCvwTfHZ/Eok9h0RpwsnZ0NeVYgG');

-- Indexes
CREATE INDEX idx_users_phone ON users(phone);
CREATE INDEX idx_custoemrs_id ON customers(id);
CREATE INDEX idx_custoemrs_customer_author ON customers(customer_author);
CREATE INDEX idx_custoemrs_customer_phone ON customers(customer_phone);
CREATE INDEX idx_custoemrs_created_at ON customers(created_at DESC);
CREATE INDEX idx_employees_id ON employees(id);
CREATE INDEX idx_employees_employee_author ON employees(employee_author);
CREATE INDEX idx_employees_employee_phone ON employees(employee_phone);
CREATE INDEX idx_employees_created_at ON employees(created_at DESC);
CREATE INDEX idx_employee_permissions_employee_id ON employee_permissions(employee_id);
CREATE INDEX idx_products_id ON products(id);
CREATE INDEX idx_products_product_author ON products(product_author);
CREATE INDEX idx_products_product_name ON products(product_name);
CREATE INDEX idx_products_product_quantity ON products(product_quantity);
CREATE INDEX idx_products_product_barcode ON products(product_barcode);
CREATE INDEX idx_products_created_at ON products(created_at DESC);
CREATE INDEX idx_purchases_id ON purchases(id);
CREATE INDEX idx_purchases_purchase_author ON purchases(purchase_author);
CREATE INDEX idx_purchases_created_at ON purchases(created_at DESC);
CREATE INDEX idx_sales_id ON sales(id);
CREATE INDEX idx_sales_sale_author ON sales(sale_author);
CREATE INDEX idx_sales_created_at ON sales(created_at DESC);
CREATE INDEX idx_vendors_id ON vendors(id);
CREATE INDEX idx_vendors_vendor_author ON vendors(vendor_author);
CREATE INDEX idx_vendors_vendor_phone ON vendors(vendor_phone);
CREATE INDEX idx_vendors_created_at ON vendors(created_at DESC);