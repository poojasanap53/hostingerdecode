create database tech_news_db;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE, -- For SEO-friendly URLs
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE, -- For SEO-friendly URLs
    excerpt TEXT,
    content TEXT NOT NULL,
    image_path VARCHAR(255),          -- Path to the article's feature image
    published_at TIMESTAMP NULL,       -- Allows scheduling posts
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);


-- Categories
INSERT INTO categories (name, slug) VALUES
('Cloud Computing', 'cloud-computing'),
('IoT', 'iot'),
('Blockchain', 'blockchain'),
('Artificial Intelligence', 'artificial-intelligence');

-- Sample Articles (Replace image_path with actual paths or placeholders)
INSERT INTO articles (category_id, title, slug, excerpt, content, image_path, published_at) VALUES
(1, 'The Future of Serverless: Trends to Watch in Cloud Computing', 'nsngk-future', 'Serverless architecture is evolving rapidly. Discover the key trends shaping its future and how they impact development.', 'Full content about serverless trends...', 'assets/images/placeholder1.webp', NOW()),
(4, 'AI Ethics: Navigating the Moral Landscape of Intelligent Machines', 'knskgn-ai-ethics-m', 'As AI becomes more powerful, ethical considerations are paramount. We explore the challenges and frameworks for responsible AI development.', 'Full content about AI ethics...', 'assets/images/placeholder2.webp', NOW()),
(2, 'Securing the Smart Home: Best Practices for IoT Devices', 'hjsbgf-securing-smar', 'The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'Full content about IoT security... The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'assets/images/placeholder3.webp', NOW());
(1, 'The Future of Serverless: Trends to Watch in Cloud Computing', 'ahfjs-future-of-serverl', 'Serverless architecture is evolving rapidly. Discover the key trends shaping its future and how they impact development.', 'Full content about serverless trends...The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'assets/images/placeholder10.webp', NOW()),
(4, 'AI Ethics: Navigating the Moral Landscape of Intelligent Machines', 'ajf-ai-ethics-mor', 'As AI becomes more powerful, ethical considerations are paramount. We explore the challenges and frameworks for responsible AI development.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'Full content about AI ethics...', 'assets/images/placeholder9.webp', NOW()),
(2, 'Securing the Smart Home: Best Practices for IoT Devices', 'ksjgks-securing-smart-hom', 'The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'Full content about IoT security...The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'assets/images/placeholder8.webp', NOW());
(1, 'The Future of Serverless: Trends to Watch in Cloud Computing', 'afksh-future-of-serverles', 'Serverless architecture is evolving rapidly. Discover the key trends shaping its future and how they impact development.', 'Full content about serverless trends...The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'assets/images/placeholder7.webp', NOW()),
(4, 'AI Ethics: Navigating the Moral Landscape of Intelligent Machines', 'ahbh-ai-ethics-mora', 'As AI becomes more powerful, ethical considerations are paramount. We explore the challenges and frameworks for responsible AI development.', 'Full content about AI ethics...The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'assets/images/placeholder6.webp', NOW()),
(2, 'Securing the Smart Home: Best Practices for IoT Devices', 'jsghjs-securing-smart-ho', 'The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'Full content about IoT security...The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.The proliferation of IoT devices in homes brings convenience but also security risks. Learn how to protect your smart home ecosystem.', 'assets/images/placeholder5.webp', NOW());