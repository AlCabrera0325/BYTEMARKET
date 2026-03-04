-- Create database manually first in phpMyAdmin, e.g., "bytemarket"

-- ---------------------------
-- Table structure for category
-- ---------------------------
CREATE TABLE category (
    category_id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    PRIMARY KEY(category_id)
);

-- Sample categories
INSERT INTO category (name, description) VALUES
('Print','Inspiring graphic design'),
('Illustration','Hand-drawn visuals'),
('Digital','Digital design products'),
('Photography','Capturing moments');

-- ---------------------------
-- Table structure for product
-- ---------------------------
CREATE TABLE product (
    product_id INT(11) NOT NULL AUTO_INCREMENT,
    category_id INT(11) NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    image VARCHAR(100) NOT NULL,
    PRIMARY KEY(product_id),
    FOREIGN KEY(category_id) REFERENCES category(category_id)
);

-- ---------------------------
-- Sample products (6 per category)
-- ---------------------------

-- Print
INSERT INTO product (category_id,name,description,price,image) VALUES
(1,'Business Card','Professional business card design.',5.99,'print1.jpg'),
(1,'Brochure','Tri-fold brochure for events.',7.99,'print2.jpg'),
(1,'Poster','High-quality poster print.',9.99,'print3.jpg'),
(1,'Flyer','Marketing flyer design.',3.99,'print4.jpg'),
(1,'Magazine','Custom magazine layout.',12.99,'print5.jpg'),
(1,'Sticker','Vinyl stickers for branding.',2.99,'print6.jpg');

-- Illustration
INSERT INTO product (category_id,name,description,price,image) VALUES
(2,'Hand-drawn Avatar','Unique cartoon avatar.',4.99,'illustration1.jpg'),
(2,'Book Illustration','Illustration for children\'s book.',8.99,'illustration2.jpg'),
(2,'Character Design','Custom character creation.',10.99,'illustration3.jpg'),
(2,'Greeting Card','Personalized greeting card.',3.99,'illustration4.jpg'),
(2,'Wall Art','Printable wall illustration.',6.99,'illustration5.jpg'),
(2,'Logo Illustration','Custom illustrated logo.',9.99,'illustration6.jpg');

-- Digital
INSERT INTO product (category_id,name,description,price,image) VALUES
(3,'Website Template','Modern responsive website.',19.99,'digital1.jpg'),
(3,'UI Kit','Complete UI design kit.',14.99,'digital2.jpg'),
(3,'Icon Set','Vector icons for apps.',7.99,'digital3.jpg'),
(3,'Presentation','Creative presentation slides.',12.99,'digital4.jpg'),
(3,'Banner Ads','Set of animated banners.',9.99,'digital5.jpg'),
(3,'Social Media Pack','Graphics for social media.',11.99,'digital6.jpg');

-- Photography
INSERT INTO product (category_id,name,description,price,image) VALUES
(4,'Landscape Photo','High-res landscape photo.',5.99,'photo1.jpg'),
(4,'Portrait','Professional portrait shot.',6.99,'photo2.jpg'),
(4,'Event Photo','Event photography session.',15.99,'photo3.jpg'),
(4,'Product Photo','Product photography.',12.99,'photo4.jpg'),
(4,'Stock Image','Royalty-free stock image.',4.99,'photo5.jpg'),
(4,'Architecture','Photo of architectural design.',9.99,'photo6.jpg');