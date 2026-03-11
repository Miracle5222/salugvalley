-- Migration: Remove payment_method column from expenses table
ALTER TABLE expenses DROP COLUMN payment_method;