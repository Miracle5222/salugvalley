-- Migration: Add receipt_image column to expenses table
ALTER TABLE expenses ADD COLUMN receipt_image VARCHAR(255) DEFAULT NULL;