CREATE TABLE IF NOT EXISTS products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    price INTEGER NOT NULL,
    category TEXT DEFAULT 'Lauk',
    image TEXT DEFAULT 'assets/img/placeholder.png',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    total_amount INTEGER NOT NULL,
    customer_name TEXT,
    payment_method TEXT DEFAULT 'Cash',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    product_id INTEGER,
    quantity INTEGER,
    price INTEGER,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);


-- Insert Sample Data
INSERT INTO products (name, price, category) VALUES 
('Nasi Putih', 5000, 'Pokok'),
('Ayam Goreng', 12000, 'Lauk'),
('Telor Dadar', 5000, 'Lauk'),
('Tempe Orek', 3000, 'Sayur'),
('Sayur Sop', 4000, 'Sayur'),
('Es Teh Manis', 5000, 'Minuman'),
('Kopi Hitam', 4000, 'Minuman'),
('Sambal Terasi', 2000, 'Tambahan');
