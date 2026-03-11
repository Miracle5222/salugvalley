-- Insert sample data for demonstration

-- 1. Insert sample users
INSERT INTO users (username, password_hash, email, role, full_name, phone, is_active) VALUES
('admin', '$2y$10$woyNqLcVt2TLV6b0SiVWK.7Z7Lqb5KWwXqE0H7i7xX7j8Q8x0xV6a', 'admin@salugvalley.com', 'admin', 'Admin User', '555-0001', TRUE),
('pm1', '$2y$10$woyNqLcVt2TLV6b0SiVWK.7Z7Lqb5KWwXqE0H7i7xX7j8Q8x0xV6a', 'pm@salugvalley.com', 'project_manager', 'John Project Manager', '555-0002', TRUE),
('owner1', '$2y$10$woyNqLcVt2TLV6b0SiVWK.7Z7Lqb5KWwXqE0H7i7xX7j8Q8x0xV6a', 'owner@salugvalley.com', 'owner', 'Maria Owner', '555-0003', TRUE),
('contractor1', '$2y$10$woyNqLcVt2TLV6b0SiVWK.7Z7Lqb5KWwXqE0H7i7xX7j8Q8x0xV6a', 'contractor@salugvalley.com', 'contractor', 'Carlos Contractor', '555-0004', TRUE);

-- 2. Insert sample projects
INSERT INTO projects (project_code, project_name, description, location, address, budget, estimated_cost, status, priority, owner_id, project_manager_id, created_by, start_date, end_date, deadline) VALUES
('PROJ-001', 'Residential Building A', 'A modern 5-story residential building with 50 units', 'Quezon City', '123 Main St, Quezon City', 5000000.00, 4800000.00, 'ongoing', 'high', 3, 2, 1, '2025-01-15', '2026-06-30', '2026-06-15'),
('PROJ-002', 'Commercial Mall Development', 'A shopping mall with retail spaces and food court', 'Manila', '456 Trade Ave, Manila', 15000000.00, 14500000.00, 'proposed', 'medium', 3, 2, 1, '2026-03-01', '2027-12-31', '2027-12-15'),
('PROJ-003', 'School Building Renovation', 'Renovation of existing school facilities', 'Makati', '789 Education Blvd, Makati', 2500000.00, 2400000.00, 'approved', 'high', 3, 2, 1, '2026-02-01', '2026-11-30', '2026-11-15');

-- 3. Insert project phases
INSERT INTO project_phases (project_id, phase_name, phase_description, sequence_order, start_date, end_date, status, completion_percentage, estimated_budget, actual_cost) VALUES
(1, 'Foundation & Structural Work', 'Excavation, foundation laying, and structural concrete work', 1, '2025-01-15', '2025-06-30', 'in_progress', 60.00, 1200000.00, 750000.00),
(1, 'Electrical & Plumbing Installation', 'Installation of all electrical and plumbing systems', 2, '2025-07-01', '2025-10-31', 'not_started', 0.00, 800000.00, 0.00),
(1, 'Interior Finishing & Paint', 'Interior decoration, painting, and finishing work', 3, '2025-11-01', '2026-06-30', 'not_started', 0.00, 800000.00, 0.00),
(2, 'Site Preparation & Planning', 'Land survey, site clearing, and planning approval', 1, '2026-03-01', '2026-05-31', 'not_started', 0.00, 3000000.00, 0.00),
(2, 'Construction Phase', 'Main construction of mall structure', 2, '2026-06-01', '2027-06-30', 'not_started', 0.00, 9000000.00, 0.00),
(3, 'Assessment & Planning', 'Building assessment and renovation planning', 1, '2026-02-01', '2026-03-15', 'in_progress', 80.00, 300000.00, 250000.00);

-- 4. Insert budget allocations
INSERT INTO budget_allocations (project_id, category, subcategory, description, allocated_amount, spent_amount, vendor_name, payment_status, date_allocated, due_date) VALUES
(1, 'labor', 'Skilled Workers', 'Wages for skilled construction workers', 1500000.00, 500000.00, 'Local Construction Union', 'partial', '2025-01-15', '2025-12-31'),
(1, 'materials', 'Concrete & Steel', 'Cement, reinforcing steel, and aggregates', 1800000.00, 900000.00, 'Manila Building Supplies Co.', 'partial', '2025-01-15', '2025-12-31'),
(1, 'equipment', 'Heavy Machinery', 'Excavators, cranes, and construction equipment rental', 800000.00, 200000.00, 'Equipment Rental Services', 'partial', '2025-01-15', '2025-06-30'),
(2, 'permits', 'Government Permits', 'Building permits and zoning approvals', 500000.00, 0.00, 'Local Government Unit', 'pending', '2026-02-01', '2026-05-01'),
(3, 'materials', 'Paint & Finishing', 'Interior paint, tiles, and finishing materials', 600000.00, 150000.00, 'Home Depot Philippines', 'partial', '2026-02-01', '2026-10-31');

-- 5. Insert expenses
INSERT INTO expenses (project_id, allocation_id, category, description, amount, transaction_date, payment_method, status, approved_by) VALUES
(1, 1, 'labor', 'Weekly payroll for 50 construction workers', 45000.00, '2025-02-01', 'transfer', 'paid', 1),
(1, 1, 'labor', 'Weekly payroll for 50 construction workers', 50000.00, '2025-02-08', 'transfer', 'paid', 1),
(1, 2, 'materials', 'Delivery of 500 bags of cement', 75000.00, '2025-02-05', 'check', 'approved', 1),
(1, 3, 'equipment', 'Excavator rental - February', 35000.00, '2025-02-10', 'transfer', 'pending', 2),
(3, 5, 'materials', 'Paint supplies for school renovation', 45000.00, '2026-02-15', 'cash', 'approved', 2);

-- 6. Insert progress reports
INSERT INTO progress_reports (project_id, phase_id, reported_by, report_date, overall_progress, work_completed, issues_encountered, next_steps, safety_notes, labor_hours) VALUES
(1, 1, 2, '2025-02-10', 30.00, 'Excavation 80% complete. Foundation trenches prepared. Concrete pouring scheduled for next week.', 'Minor delay in concrete delivery. Can be recovered by working weekends.', 'Continue foundation work. Install temporary scaffolding. Begin concrete pouring phase.', 'No incidents reported. Good safety compliance. Workers wearing PPE properly.', 480),
(1, 1, 2, '2025-02-17', 45.00, 'Foundation concrete pouring 60% complete. Steel reinforcement installation ongoing. Site cleanup and debris removal done.', 'Heavy rain delayed concrete curing. Adjusted timeline by 3 days.', 'Complete foundation concrete pouring. Install structural steel beams. Prepare for next phase handoff.', 'Weather precautions in place. No safety incidents.', 520),
(3, 6, 2, '2026-02-20', 80.00, 'Building assessment completed. Assessment report prepared. Renovation plan approved by management. Material requisition submitted.', 'Asbestos found in old pipes - requires special handling. This added $50k to budget.', 'Order materials. Obtain asbestos removal special permit. Begin material delivery coordination.', 'Health & safety briefing conducted. Special protocols for asbestos removal in place.', 120);

-- 7. Insert project tasks
INSERT INTO tasks (project_id, phase_id, task_name, description, assigned_to, priority, status, start_date, due_date, estimated_hours, actual_hours, completion_percentage) VALUES
(1, 1, 'Site Clearing & Preparation', 'Clear vegetation and prepare work site for excavation', 4, 'high', 'completed', '2025-01-15', '2025-01-25', 40.00, 38.00, 100.00),
(1, 1, 'Foundation Trenching', 'Dig foundation trenches according to specifications', 4, 'high', 'in_progress', '2025-01-26', '2025-02-15', 80.00, 50.00, 60.00),
(1, 1, 'Steel Reinforcement Installation', 'Install reinforcing steel bars in foundation trench', 4, 'high', 'in_progress', '2025-02-01', '2025-02-28', 120.00, 65.00, 55.00),
(1, 2, 'Electrical Planning & Design', 'Create electrical layout plan and specifications', 2, 'medium', 'todo', '2025-07-01', '2025-07-31', 60.00, 0.00, 0.00),
(3, 6, 'Asbestos Material Identification', 'Identify and document asbestos-containing materials', 4, 'critical', 'completed', '2026-02-02', '2026-02-15', 30.00, 32.00, 100.00),
(3, 6, 'Repair Assessment Documentation', 'Document all areas requiring repair and required materials', 2, 'high', 'in_progress', '2026-02-10', '2026-02-28', 50.00, 30.00, 60.00);

-- Note: Sample passwords are hashed with password 'password123'
-- Users can login with:
-- admin@salugvalley.com / password123
-- pm@salugvalley.com / password123
-- owner@salugvalley.com / password123
-- contractor@salugvalley.com / password123
