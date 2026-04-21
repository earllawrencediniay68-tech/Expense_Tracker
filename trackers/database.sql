-- Expense Tracker Application - PostgreSQL Database Schema
-- Author: Student Project
-- Description: Database structure for the Expense Tracker App

-- Drop tables if they already exist (for re-runs)
DROP TABLE IF EXISTS expenses;
DROP TABLE IF EXISTS users;

-- TABLE: users
-- Stores login credentials for each user
CREATE TABLE users (
    id          SERIAL PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,  -- stores hashed password (bcrypt)
    full_name   VARCHAR(100) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- TABLE: expenses
-- Stores every expense record linked to a user
CREATE TABLE expenses (
    id           SERIAL PRIMARY KEY,
    user_id      INT           NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title        VARCHAR(150)  NOT NULL,                          -- Name of the expense
    category     VARCHAR(50)   NOT NULL,                          -- e.g. Food, Transport
    amount       NUMERIC(10,2) NOT NULL CHECK (amount > 0),       -- Expense amount in PHP
    expense_date DATE          NOT NULL,                          -- Date expense occurred
    notes        TEXT,                                            -- Optional notes/description
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SEED DATA: Earl user
-- Username: Earl  |  Password: password123
-- (password hashed with PHP password_hash using PASSWORD_BCRYPT)

INSERT INTO users (username, password, full_name) VALUES
(
    'Earl',
    '$2y$10$h2xqKgbbLum4GcwrCXuVMuxovazGdmXd2czYKpzYjVzCjpgnZBjqG',
    'Earl lawrence Dini-ay'
);

-- SEED DATA: Pre-loaded expense records for demo_user
INSERT INTO expenses (user_id, title, category, amount, expense_date, notes) VALUES
(1, 'Grocery Shopping',      'Food',          850.00,  '2026-03-01', 'Weekly grocery run at SM Supermarket — rice, veggies, and toiletries.'),
(1, 'Jeepney Fare',          'Transport',      35.00,  '2026-03-02', 'Daily commute to school and back home.'),
(1, 'Electric Bill',         'Utilities',    1200.00,  '2026-03-03', 'Monthly electricity bill for March. Higher due to summer heat.'),
(1, 'Jollibee Lunch',        'Food',          189.00,  '2026-03-04', 'Lunch with classmates after our morning class. Ordered Chickenjoy.'),
(1, 'School Supplies',       'Education',     420.00,  '2026-03-05', 'Bought ballpens, notebook, and a new highlighter set for the semester.'),
(1, 'Mobile Load',           'Communication',  99.00,  '2026-03-06', 'Prepaid load for data and calls this week.'),
(1, 'Netflix Subscription',  'Entertainment', 299.00,  '2026-03-07', 'Monthly Netflix subscription — shared with two housemates.'),
(1, 'Laundry Service',       'Personal',      150.00,  '2026-03-08', 'Drop-off laundry service for the week.'),
(1, 'Water Bill',            'Utilities',     350.00,  '2026-03-10', 'Monthly water bill. Within the normal range.'),
(1, 'Vitamins & Medicine',   'Health',        280.00,  '2026-03-11', 'Bought Vitamin C and paracetamol from the pharmacy.'),
(1, 'Taxi to Airport',       'Transport',     450.00,  '2026-03-12', 'Grab car to pick up a relative from the airport.'),
(1, 'Dinner at Mang Inasal', 'Food',          215.00,  '2026-03-13', 'Dinner treat for finishing midterm exams.'),
(1, 'Photocopy & Printing',  'Education',      60.00,  '2026-03-14', 'Printed modules and photocopied reviewer sheets.'),
(1, 'Gym Membership',        'Health',        500.00,  '2026-03-15', 'Monthly gym fee. Trying to stay active this semester.'),
(1, 'Snacks & Coffee',       'Food',          120.00,  '2026-03-16', 'Bought milk tea and bread while studying at the library.');
