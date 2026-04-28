-- Update jobs table to add image column
-- Run this in your MySQL/RDS database

USE job_seekers;

-- Add image column to jobs table
ALTER TABLE jobs ADD COLUMN image LONGTEXT AFTER description;

-- Optional: Add sample image URLs to existing jobs (you can skip this)
-- These are placeholder image URLs - replace with real images later
UPDATE jobs SET image = 'https://via.placeholder.com/800x400/00ff33/000000?text=Full-stack+Developer' WHERE id = 1;
UPDATE jobs SET image = 'https://via.placeholder.com/800x400/00ff33/000000?text=Therapeutic+Specialist' WHERE id = 2;
UPDATE jobs SET image = 'https://via.placeholder.com/800x400/00ff33/000000?text=Marketing+Specialist' WHERE id = 3;
