USE dota_forum;

-- Run once on existing DB
ALTER TABLE users
  ADD COLUMN avatar VARCHAR(255) NULL DEFAULT NULL
  AFTER tickets;
