-- MediStock schema for NeonDB (serverless PostgreSQL 16+)
-- Run through database/migrate.php or psql. Destructive on re-run.

BEGIN;

CREATE EXTENSION IF NOT EXISTS pg_trgm;

DROP TABLE IF EXISTS activity_logs, login_attempts, stock_adjustments,
    sale_items, sales, purchase_items, stock_batches, purchases,
    medicines, customers, suppliers, categories, users, settings CASCADE;

CREATE OR REPLACE FUNCTION set_updated_at() RETURNS trigger AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TABLE users (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'staff',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    animations_enabled BOOLEAN NOT NULL DEFAULT TRUE,
    last_login_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT users_email_key UNIQUE (email),
    CONSTRAINT users_role_check CHECK (role IN ('admin', 'staff')),
    CONSTRAINT users_email_check CHECK (position('@' IN email) > 1)
);

CREATE TABLE settings (
    id SMALLINT PRIMARY KEY DEFAULT 1,
    store_name VARCHAR(150) NOT NULL DEFAULT 'MediStock Pharmacy',
    store_address TEXT NOT NULL DEFAULT '',
    store_phone VARCHAR(30) NOT NULL DEFAULT '',
    store_email VARCHAR(150) NOT NULL DEFAULT '',
    gst_number VARCHAR(30) NOT NULL DEFAULT '',
    drug_license_no VARCHAR(40) NOT NULL DEFAULT '',
    currency VARCHAR(3) NOT NULL DEFAULT 'INR',
    default_gst_rate NUMERIC(5,2) NOT NULL DEFAULT 5.00,
    invoice_prefix VARCHAR(10) NOT NULL DEFAULT 'INV',
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT settings_single_row CHECK (id = 1),
    CONSTRAINT settings_gst_check CHECK (default_gst_rate >= 0 AND default_gst_rate <= 100)
);

CREATE TABLE categories (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    description TEXT,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT categories_name_key UNIQUE (name)
);

CREATE TABLE suppliers (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    company_name VARCHAR(150) NOT NULL DEFAULT '',
    phone VARCHAR(25) NOT NULL DEFAULT '',
    email VARCHAR(150) NOT NULL DEFAULT '',
    address TEXT NOT NULL DEFAULT '',
    gst_number VARCHAR(30) NOT NULL DEFAULT '',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE customers (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(25) NOT NULL DEFAULT '',
    email VARCHAR(150) NOT NULL DEFAULT '',
    address TEXT NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE medicines (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    generic_name VARCHAR(180) NOT NULL DEFAULT '',
    category_id BIGINT REFERENCES categories (id) ON DELETE RESTRICT,
    manufacturer VARCHAR(150) NOT NULL DEFAULT '',
    unit VARCHAR(20) NOT NULL DEFAULT 'strip',
    mrp NUMERIC(10,2) NOT NULL DEFAULT 0,
    purchase_price NUMERIC(10,2) NOT NULL DEFAULT 0,
    gst_rate NUMERIC(5,2) NOT NULL DEFAULT 5.00,
    reorder_level INTEGER NOT NULL DEFAULT 10,
    description TEXT,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT medicines_mrp_check CHECK (mrp >= 0),
    CONSTRAINT medicines_purchase_price_check CHECK (purchase_price >= 0),
    CONSTRAINT medicines_gst_check CHECK (gst_rate >= 0 AND gst_rate <= 100),
    CONSTRAINT medicines_reorder_check CHECK (reorder_level >= 0),
    CONSTRAINT medicines_unit_check CHECK (unit IN ('strip', 'tablet', 'bottle', 'tube', 'box', 'vial', 'sachet', 'unit'))
);

CREATE TABLE purchases (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    invoice_number VARCHAR(50) NOT NULL,
    supplier_id BIGINT NOT NULL REFERENCES suppliers (id) ON DELETE RESTRICT,
    purchase_date DATE NOT NULL DEFAULT CURRENT_DATE,
    subtotal NUMERIC(12,2) NOT NULL DEFAULT 0,
    tax_amount NUMERIC(12,2) NOT NULL DEFAULT 0,
    total NUMERIC(12,2) NOT NULL DEFAULT 0,
    notes TEXT,
    created_by BIGINT REFERENCES users (id) ON DELETE SET NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT purchases_invoice_key UNIQUE (invoice_number),
    CONSTRAINT purchases_subtotal_check CHECK (subtotal >= 0),
    CONSTRAINT purchases_tax_check CHECK (tax_amount >= 0),
    CONSTRAINT purchases_total_check CHECK (total >= 0)
);

CREATE TABLE stock_batches (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    medicine_id BIGINT NOT NULL REFERENCES medicines (id) ON DELETE CASCADE,
    batch_number VARCHAR(60) NOT NULL,
    expiry_date DATE NOT NULL,
    quantity_received INTEGER NOT NULL,
    quantity_available INTEGER NOT NULL,
    purchase_price NUMERIC(10,2) NOT NULL DEFAULT 0,
    supplier_id BIGINT REFERENCES suppliers (id) ON DELETE SET NULL,
    purchase_id BIGINT REFERENCES purchases (id) ON DELETE SET NULL,
    received_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT stock_batches_received_check CHECK (quantity_received > 0),
    CONSTRAINT stock_batches_available_check CHECK (quantity_available >= 0),
    CONSTRAINT stock_batches_price_check CHECK (purchase_price >= 0)
);

CREATE TABLE purchase_items (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    purchase_id BIGINT NOT NULL REFERENCES purchases (id) ON DELETE CASCADE,
    medicine_id BIGINT NOT NULL REFERENCES medicines (id) ON DELETE RESTRICT,
    batch_id BIGINT REFERENCES stock_batches (id) ON DELETE SET NULL,
    quantity INTEGER NOT NULL,
    unit_cost NUMERIC(10,2) NOT NULL,
    line_total NUMERIC(12,2) NOT NULL,
    CONSTRAINT purchase_items_quantity_check CHECK (quantity > 0),
    CONSTRAINT purchase_items_cost_check CHECK (unit_cost >= 0),
    CONSTRAINT purchase_items_total_check CHECK (line_total >= 0)
);

CREATE TABLE sales (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    invoice_number VARCHAR(50) NOT NULL,
    customer_id BIGINT REFERENCES customers (id) ON DELETE SET NULL,
    subtotal NUMERIC(12,2) NOT NULL DEFAULT 0,
    discount NUMERIC(12,2) NOT NULL DEFAULT 0,
    tax_total NUMERIC(12,2) NOT NULL DEFAULT 0,
    grand_total NUMERIC(12,2) NOT NULL DEFAULT 0,
    payment_method VARCHAR(10) NOT NULL DEFAULT 'cash',
    sale_date DATE NOT NULL DEFAULT CURRENT_DATE,
    created_by BIGINT REFERENCES users (id) ON DELETE SET NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT sales_invoice_key UNIQUE (invoice_number),
    CONSTRAINT sales_payment_check CHECK (payment_method IN ('cash', 'card', 'upi')),
    CONSTRAINT sales_subtotal_check CHECK (subtotal >= 0),
    CONSTRAINT sales_discount_check CHECK (discount >= 0),
    CONSTRAINT sales_tax_check CHECK (tax_total >= 0),
    CONSTRAINT sales_total_check CHECK (grand_total >= 0)
);

CREATE TABLE sale_items (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    sale_id BIGINT NOT NULL REFERENCES sales (id) ON DELETE CASCADE,
    medicine_id BIGINT NOT NULL REFERENCES medicines (id) ON DELETE RESTRICT,
    batch_id BIGINT REFERENCES stock_batches (id) ON DELETE SET NULL,
    quantity INTEGER NOT NULL,
    unit_price NUMERIC(10,2) NOT NULL,
    gst_rate NUMERIC(5,2) NOT NULL DEFAULT 0,
    line_subtotal NUMERIC(12,2) NOT NULL,
    line_tax NUMERIC(12,2) NOT NULL,
    line_total NUMERIC(12,2) NOT NULL,
    CONSTRAINT sale_items_quantity_check CHECK (quantity > 0),
    CONSTRAINT sale_items_price_check CHECK (unit_price >= 0),
    CONSTRAINT sale_items_gst_check CHECK (gst_rate >= 0 AND gst_rate <= 100),
    CONSTRAINT sale_items_subtotal_check CHECK (line_subtotal >= 0),
    CONSTRAINT sale_items_tax_check CHECK (line_tax >= 0),
    CONSTRAINT sale_items_total_check CHECK (line_total >= 0)
);

CREATE TABLE stock_adjustments (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    medicine_id BIGINT NOT NULL REFERENCES medicines (id) ON DELETE CASCADE,
    batch_id BIGINT REFERENCES stock_batches (id) ON DELETE CASCADE,
    adjustment_type VARCHAR(10) NOT NULL,
    quantity_delta INTEGER NOT NULL,
    reason_code VARCHAR(20) NOT NULL DEFAULT 'correction',
    reason TEXT,
    created_by BIGINT REFERENCES users (id) ON DELETE SET NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT stock_adjustments_type_check CHECK (adjustment_type IN ('increase', 'decrease')),
    CONSTRAINT stock_adjustments_delta_check CHECK (quantity_delta <> 0),
    CONSTRAINT stock_adjustments_reason_check CHECK (reason_code IN ('damage', 'expiry', 'correction', 'audit', 'return', 'other'))
);

CREATE TABLE activity_logs (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id BIGINT REFERENCES users (id) ON DELETE SET NULL,
    action VARCHAR(60) NOT NULL,
    entity_type VARCHAR(40) NOT NULL DEFAULT '',
    entity_id BIGINT,
    details JSONB,
    ip_address VARCHAR(45) NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE login_attempts (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    email VARCHAR(150) NOT NULL DEFAULT '',
    ip_address VARCHAR(45) NOT NULL DEFAULT '',
    successful BOOLEAN NOT NULL DEFAULT FALSE,
    attempted_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- Search and filter indexes.
CREATE INDEX medicines_name_trgm_idx ON medicines USING gin (name gin_trgm_ops);
CREATE INDEX medicines_generic_trgm_idx ON medicines USING gin (generic_name gin_trgm_ops);
CREATE INDEX medicines_category_idx ON medicines (category_id);
CREATE INDEX medicines_active_idx ON medicines (is_active);

CREATE INDEX stock_batches_medicine_idx ON stock_batches (medicine_id);
CREATE INDEX stock_batches_expiry_idx ON stock_batches (expiry_date);
CREATE INDEX stock_batches_batch_trgm_idx ON stock_batches USING gin (batch_number gin_trgm_ops);

CREATE INDEX suppliers_name_trgm_idx ON suppliers USING gin (name gin_trgm_ops);
CREATE INDEX suppliers_company_trgm_idx ON suppliers USING gin (company_name gin_trgm_ops);
CREATE INDEX customers_name_trgm_idx ON customers USING gin (name gin_trgm_ops);
CREATE INDEX customers_phone_idx ON customers (phone);

CREATE INDEX purchases_date_idx ON purchases (purchase_date);
CREATE INDEX purchases_supplier_idx ON purchases (supplier_id);
CREATE INDEX purchase_items_purchase_idx ON purchase_items (purchase_id);

CREATE INDEX sales_date_idx ON sales (sale_date);
CREATE INDEX sales_customer_idx ON sales (customer_id);
CREATE INDEX sales_created_at_idx ON sales (created_at);
CREATE INDEX sale_items_sale_idx ON sale_items (sale_id);
CREATE INDEX sale_items_medicine_idx ON sale_items (medicine_id);

CREATE INDEX stock_adjustments_created_idx ON stock_adjustments (created_at);
CREATE INDEX activity_logs_created_idx ON activity_logs (created_at);
CREATE INDEX activity_logs_user_idx ON activity_logs (user_id);

CREATE INDEX login_attempts_email_idx ON login_attempts (email, attempted_at);
CREATE INDEX login_attempts_ip_idx ON login_attempts (ip_address, attempted_at);

-- updated_at triggers for mutable master data.
CREATE TRIGGER users_updated_at BEFORE UPDATE ON users
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER categories_updated_at BEFORE UPDATE ON categories
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER suppliers_updated_at BEFORE UPDATE ON suppliers
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER customers_updated_at BEFORE UPDATE ON customers
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER medicines_updated_at BEFORE UPDATE ON medicines
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER purchases_updated_at BEFORE UPDATE ON purchases
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER sales_updated_at BEFORE UPDATE ON sales
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();
CREATE TRIGGER settings_updated_at BEFORE UPDATE ON settings
    FOR EACH ROW EXECUTE FUNCTION set_updated_at();

COMMIT;
