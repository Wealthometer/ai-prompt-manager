-- Sample data for AI Prompt Manager
-- Run this after importing schema.sql to populate with test data

USE ai_prompt_manager;

-- Insert sample users (password is 'password123' for all)
INSERT INTO users (username, email, password_hash) VALUES
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('ai_enthusiast', 'ai@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample tags
INSERT INTO tags (name, slug) VALUES
('chatgpt', 'chatgpt'),
('writing', 'writing'),
('coding', 'coding'),
('business', 'business'),
('creative', 'creative'),
('data-analysis', 'data-analysis'),
('seo', 'seo'),
('marketing', 'marketing'),
('education', 'education'),
('productivity', 'productivity');

-- Insert sample prompts
INSERT INTO prompts (user_id, title, content, description, is_public, views) VALUES
(1, 'Professional Email Writer', 'You are a professional email writer. Please write a [formal/informal] email to [recipient] about [topic]. The tone should be [professional/friendly/urgent]. Include:\n- A clear subject line\n- Proper greeting\n- Well-structured body\n- Appropriate closing', 'Generate professional emails for any purpose', 1, 45),
(1, 'Code Review Assistant', 'Please review the following code and provide:\n1. Bug identification\n2. Performance improvements\n3. Best practice suggestions\n4. Security concerns\n\nCode:\n```\n[paste code here]\n```', 'Get detailed code reviews with actionable feedback', 1, 89),
(2, 'Blog Post Generator', 'Write a comprehensive blog post about [topic] that:\n- Is 1000-1500 words long\n- Includes an engaging introduction\n- Has 5-7 main sections with subheadings\n- Uses SEO-friendly language\n- Ends with a strong conclusion and call-to-action', 'Create SEO-optimized blog posts on any topic', 1, 127),
(2, 'Social Media Content Creator', 'Create social media posts for [platform] about [topic]:\n- Write 3 variations\n- Include relevant hashtags\n- Keep within character limits\n- Make it engaging and shareable\n- Add emoji where appropriate', 'Generate engaging social media content', 1, 203),
(3, 'Meeting Summarizer', 'Summarize the following meeting notes:\n- Key decisions made\n- Action items with owners\n- Important deadlines\n- Follow-up questions\n\nMeeting notes:\n[paste notes here]', 'Transform meeting notes into actionable summaries', 1, 76),
(3, 'Product Description Writer', 'Write a compelling product description for:\nProduct: [name]\nFeatures: [list features]\nTarget audience: [audience]\n\nInclude:\n- Attention-grabbing headline\n- Key benefits (not just features)\n- Emotional appeal\n- Clear call-to-action', 'Create persuasive product descriptions', 1, 112),
(1, 'Interview Question Generator', 'Generate 10 interview questions for a [job title] position focusing on:\n- Technical skills\n- Problem-solving abilities\n- Cultural fit\n- Experience level: [junior/mid/senior]\n\nInclude sample answer guidelines.', 'Create comprehensive interview questions', 1, 58),
(2, 'Learning Path Creator', 'Create a learning path for mastering [skill/topic]:\n- Break down into phases (beginner, intermediate, advanced)\n- Suggest resources for each phase\n- Include practice projects\n- Estimated timeline\n- Prerequisites', 'Design structured learning paths for any skill', 1, 94);

-- Link tags to prompts
INSERT INTO prompt_tags (prompt_id, tag_id) VALUES
(1, 2), (1, 8), (1, 10),  -- Email Writer: writing, marketing, productivity
(2, 3), (2, 10),           -- Code Review: coding, productivity
(3, 2), (3, 7), (3, 8),    -- Blog Post: writing, seo, marketing
(4, 8), (4, 5),            -- Social Media: marketing, creative
(5, 4), (5, 10),           -- Meeting Summarizer: business, productivity
(6, 8), (6, 2),            -- Product Description: marketing, writing
(7, 4), (7, 9),            -- Interview Questions: business, education
(8, 9), (8, 10);           -- Learning Path: education, productivity

-- Insert sample ratings
INSERT INTO ratings (prompt_id, user_id, rating, review) VALUES
(1, 2, 5, 'This prompt saves me so much time on emails! Highly recommended.'),
(1, 3, 4, 'Very useful, though sometimes needs minor tweaking for specific contexts.'),
(2, 2, 5, 'Excellent for code reviews. Catches issues I might have missed.'),
(3, 1, 4, 'Great starting point for blog posts. Needs some personalization but very solid.'),
(3, 3, 5, 'Amazing for SEO content. My blog traffic has increased significantly!'),
(4, 1, 5, 'Perfect for social media management. Creates engaging content every time.'),
(5, 2, 4, 'Very helpful for organizing meeting notes. Clear and concise output.'),
(6, 3, 5, 'Converted my product descriptions and saw a 30% increase in conversions!'),
(7, 3, 4, 'Good variety of questions. Helps structure interviews effectively.'),
(8, 1, 5, 'Comprehensive learning paths. Followed one and learned React in 3 months!');

-- Insert sample collections
INSERT INTO collections (user_id, name, description, is_public) VALUES
(1, 'Business Essentials', 'Collection of prompts for business professionals', 1),
(2, 'Content Creation Toolkit', 'Everything you need for content marketing', 1),
(3, 'Developer Tools', 'Prompts to boost developer productivity', 1);

-- Add prompts to collections
INSERT INTO collection_prompts (collection_id, prompt_id, position) VALUES
(1, 1, 1),  -- Business Essentials
(1, 5, 2),
(1, 7, 3),
(2, 3, 1),  -- Content Creation Toolkit
(2, 4, 2),
(2, 6, 3),
(3, 2, 1),  -- Developer Tools
(3, 8, 2);

-- Update view counts to match ratings
UPDATE prompts SET views = FLOOR(RAND() * 200) + 50 WHERE is_public = 1;
