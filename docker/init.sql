CREATE TABLE IF NOT EXISTS payouts (
    id SERIAL PRIMARY KEY,
    reference VARCHAR(32) NOT NULL UNIQUE,
    merchant_reference VARCHAR(64) NOT NULL,
    amount REAL NOT NULL,
    currency VARCHAR(3) NOT NULL,
    phone_number VARCHAR(15) NOT NULL,
    status VARCHAR(16) NOT NULL DEFAULT 'PENDING',
    provider_reference VARCHAR(64),
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_payouts_merchant_reference ON payouts (merchant_reference);
CREATE INDEX idx_payouts_status ON payouts (status);
