-- Hamrobio Seed Data

-- Admin user (password: admin123)
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@hamrobio.com', '$2y$12$LJ3m4ys3Gj.1x1X5YQ8Q8eF3Q0g8fZ7k2v1n9mP4xR6wT5uYhS3Wy', 'Site Admin', 'admin');

-- Demo users (password: password123)
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('ramesh', 'ramesh@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ramesh Sharma', 'user'),
('sita', 'sita@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sita Thapa', 'user'),
('hari', 'hari@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hari Bahadur KC', 'user');

-- Portfolios
INSERT INTO portfolios (user_id, template, headline, bio, location, contact_email, contact_phone, accent_color, is_published) VALUES
(2, 'developer', 'Full-Stack Developer from Kathmandu', 'नमस्ते! I build web applications with modern technologies. Passionate about clean code and open source. Currently working at a Nepali tech startup building fintech solutions.', 'Kathmandu, Nepal', 'ramesh@example.com', '+977-9841234567', '#00D4AA', 1),
(3, 'creative', 'Visual Designer & Illustrator', 'Creative designer specializing in brand identity and digital illustration. I love bringing ideas to life through vibrant visuals inspired by Nepali art and culture.', 'Pokhara, Nepal', 'sita@example.com', '+977-9851234567', '#FF6B6B', 1),
(4, 'minimal', 'Writer & Content Creator', 'I write about technology, culture, and life in Nepal. Published in Kantipur, Republica, and various online platforms. Also run a popular Nepali tech blog.', 'Lalitpur, Nepal', 'hari@example.com', '+977-9861234567', '#6C63FF', 1);

-- Links for Ramesh (developer)
INSERT INTO links (user_id, title, url, icon, sort_order, is_active) VALUES
(2, 'My GitHub Profile', 'https://github.com/ramesh', 'github', 1, 1),
(2, 'Latest Blog Post', 'https://blog.ramesh.com.np', 'globe', 2, 1),
(2, 'Download My Resume', 'https://ramesh.com.np/resume.pdf', 'file', 3, 1),
(2, 'Book a Call', 'https://calendly.com/ramesh', 'calendar', 4, 1);

-- Links for Sita (creative)
INSERT INTO links (user_id, title, url, icon, sort_order, is_active) VALUES
(3, 'Dribbble Portfolio', 'https://dribbble.com/sita', 'palette', 1, 1),
(3, 'Behance Projects', 'https://behance.net/sita', 'briefcase', 2, 1),
(3, 'Design Resources', 'https://gumroad.com/sita', 'shopping-bag', 3, 1),
(3, 'Hire Me on Fiverr', 'https://fiverr.com/sita', 'star', 4, 1);

-- Links for Hari (writer)
INSERT INTO links (user_id, title, url, icon, sort_order, is_active) VALUES
(4, 'Read My Blog', 'https://harikc.com.np', 'book-open', 1, 1),
(4, 'Medium Articles', 'https://medium.com/@hari', 'file-text', 2, 1),
(4, 'Newsletter Signup', 'https://harikc.substack.com', 'mail', 3, 1);

-- Social links
INSERT INTO social_links (user_id, platform, url, sort_order) VALUES
(2, 'github', 'https://github.com/ramesh', 1),
(2, 'linkedin', 'https://linkedin.com/in/ramesh', 2),
(2, 'facebook', 'https://facebook.com/ramesh.dev', 3),
(3, 'instagram', 'https://instagram.com/sita.designs', 1),
(3, 'tiktok', 'https://tiktok.com/@sita.art', 2),
(3, 'facebook', 'https://facebook.com/sita.thapa', 3),
(3, 'youtube', 'https://youtube.com/@sitadesigns', 4),
(4, 'facebook', 'https://facebook.com/hari.writer', 1),
(4, 'linkedin', 'https://linkedin.com/in/harikc', 2),
(4, 'youtube', 'https://youtube.com/@harikc', 3);

-- Projects for Ramesh
INSERT INTO projects (user_id, title, description, project_url, tech_stack, sort_order) VALUES
(2, 'eSewa Payment Gateway SDK', 'Open-source PHP SDK for integrating eSewa payments into web applications.', 'https://github.com/ramesh/esewa-sdk', 'PHP, API, eSewa', 1),
(2, 'Nepali Calendar App', 'Bikram Sambat calendar with event management and Tika reminders.', 'https://calendar.ramesh.com.np', 'JavaScript, PWA', 2),
(2, 'Hamro Weather', 'Real-time weather app for all 77 districts of Nepal.', 'https://weather.ramesh.com.np', 'Vue.js, OpenWeather API', 3);

-- Projects for Sita
INSERT INTO projects (user_id, title, description, project_url, tech_stack, sort_order) VALUES
(3, 'Nepal Tourism Rebrand', 'Complete brand identity redesign for Nepal Tourism Board campaign.', 'https://dribbble.com/sita/nepal-tourism', 'Illustrator, Figma', 1),
(3, 'Dashain Greeting Cards', 'Collection of 20+ digital Dashain greeting card templates.', 'https://gumroad.com/sita/dashain', 'Photoshop, Procreate', 2);
