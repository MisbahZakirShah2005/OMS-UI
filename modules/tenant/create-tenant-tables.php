<?php
// modules/tenant/create-tenant-tables.php

function createTenantTables(PDO $pdo): void
{
    try {
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL UNIQUE,
                phone VARCHAR(50) NULL,
                password_hash VARCHAR(255) NOT NULL,
                role ENUM('owner','admin','manager','picker','packer','support','viewer') NOT NULL DEFAULT 'owner',
                status ENUM('active','inactive') NOT NULL DEFAULT 'active',
                last_login_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | SETTINGS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                company_name VARCHAR(255) NOT NULL,
                company_email VARCHAR(255) NULL,
                company_phone VARCHAR(50) NULL,
                company_subdomain VARCHAR(100) NOT NULL,
                company_address TEXT NULL,
                timezone VARCHAR(100) NOT NULL DEFAULT 'Asia/Karachi',
                currency_code VARCHAR(10) NOT NULL DEFAULT 'PKR',
                date_format VARCHAR(20) NOT NULL DEFAULT 'Y-m-d',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | WAREHOUSES
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS warehouses (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                code VARCHAR(100) NOT NULL UNIQUE,
                address TEXT NULL,
                city VARCHAR(100) NULL,
                state VARCHAR(100) NULL,
                country VARCHAR(100) NULL,
                postal_code VARCHAR(20) NULL,
                phone VARCHAR(50) NULL,
                is_default TINYINT(1) NOT NULL DEFAULT 0,
                status ENUM('active','inactive') NOT NULL DEFAULT 'active',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS warehouse_locations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                warehouse_id INT NOT NULL,
                location_code VARCHAR(100) NOT NULL,
                zone_name VARCHAR(100) NULL,
                aisle VARCHAR(50) NULL,
                rack VARCHAR(50) NULL,
                shelf VARCHAR(50) NULL,
                bin VARCHAR(50) NULL,
                status ENUM('active','inactive') NOT NULL DEFAULT 'active',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_warehouse_locations_warehouse
                    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
                    ON DELETE CASCADE,
                UNIQUE KEY uniq_warehouse_location_code (warehouse_id, location_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | CATALOG
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                parent_id INT NULL,
                name VARCHAR(255) NOT NULL,
                slug VARCHAR(255) NULL,
                status ENUM('active','inactive') NOT NULL DEFAULT 'active',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_categories_parent
                    FOREIGN KEY (parent_id) REFERENCES categories(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS brands (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL UNIQUE,
                slug VARCHAR(255) NULL,
                status ENUM('active','inactive') NOT NULL DEFAULT 'active',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                category_id INT NULL,
                brand_id INT NULL,
                product_type ENUM('simple','variable','bundle','digital') NOT NULL DEFAULT 'simple',
                name VARCHAR(255) NOT NULL,
                slug VARCHAR(255) NULL,
                description LONGTEXT NULL,
                short_description TEXT NULL,
                default_sku VARCHAR(100) NULL,
                barcode VARCHAR(100) NULL,
                status ENUM('draft','active','inactive','archived') NOT NULL DEFAULT 'active',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_products_category
                    FOREIGN KEY (category_id) REFERENCES categories(id)
                    ON DELETE SET NULL,
                CONSTRAINT fk_products_brand
                    FOREIGN KEY (brand_id) REFERENCES brands(id)
                    ON DELETE SET NULL,
                KEY idx_products_name (name),
                KEY idx_products_default_sku (default_sku),
                KEY idx_products_barcode (barcode)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS product_variants (
                id INT AUTO_INCREMENT PRIMARY KEY,
                product_id INT NOT NULL,
                sku VARCHAR(100) NOT NULL UNIQUE,
                barcode VARCHAR(100) NULL,
                option_values_json LONGTEXT NULL,
                cost_price DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                selling_price DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                compare_at_price DECIMAL(14,2) NULL,
                weight DECIMAL(12,3) NULL,
                length DECIMAL(12,2) NULL,
                width DECIMAL(12,2) NULL,
                height DECIMAL(12,2) NULL,
                image_url VARCHAR(500) NULL,
                requires_shipping TINYINT(1) NOT NULL DEFAULT 1,
                taxable TINYINT(1) NOT NULL DEFAULT 1,
                status ENUM('active','inactive','archived') NOT NULL DEFAULT 'active',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_product_variants_product
                    FOREIGN KEY (product_id) REFERENCES products(id)
                    ON DELETE CASCADE,
                KEY idx_variants_product_id (product_id),
                KEY idx_variants_barcode (barcode)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS product_images (
                id INT AUTO_INCREMENT PRIMARY KEY,
                product_id INT NOT NULL,
                variant_id INT NULL,
                image_url VARCHAR(500) NOT NULL,
                sort_order INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_product_images_product
                    FOREIGN KEY (product_id) REFERENCES products(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_product_images_variant
                    FOREIGN KEY (variant_id) REFERENCES product_variants(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | CHANNEL MAPPINGS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS product_channel_mappings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                integration_id INT NOT NULL,
                product_id INT NOT NULL,
                variant_id INT NULL,
                external_product_id VARCHAR(255) NULL,
                external_variant_id VARCHAR(255) NULL,
                external_sku VARCHAR(100) NULL,
                listing_status VARCHAR(100) NULL,
                last_synced_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_product_channel_mappings_product
                    FOREIGN KEY (product_id) REFERENCES products(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_product_channel_mappings_variant
                    FOREIGN KEY (variant_id) REFERENCES product_variants(id)
                    ON DELETE SET NULL,
                UNIQUE KEY uniq_product_channel_mapping (integration_id, external_product_id, external_variant_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | INVENTORY
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS inventory (
                id INT AUTO_INCREMENT PRIMARY KEY,
                variant_id INT NOT NULL,
                warehouse_id INT NOT NULL,
                location_id INT NULL,
                on_hand_qty INT NOT NULL DEFAULT 0,
                reserved_qty INT NOT NULL DEFAULT 0,
                available_qty INT NOT NULL DEFAULT 0,
                incoming_qty INT NOT NULL DEFAULT 0,
                damaged_qty INT NOT NULL DEFAULT 0,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_inventory_variant
                    FOREIGN KEY (variant_id) REFERENCES product_variants(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_inventory_warehouse
                    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_inventory_location
                    FOREIGN KEY (location_id) REFERENCES warehouse_locations(id)
                    ON DELETE SET NULL,
                UNIQUE KEY uniq_inventory_variant_warehouse_location (variant_id, warehouse_id, location_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS inventory_movements (
                id INT AUTO_INCREMENT PRIMARY KEY,
                variant_id INT NOT NULL,
                warehouse_id INT NOT NULL,
                location_id INT NULL,
                movement_type ENUM('in','out','reserve','release','adjustment','return','damage','transfer_in','transfer_out') NOT NULL,
                reference_type VARCHAR(100) NULL,
                reference_id INT NULL,
                quantity INT NOT NULL,
                notes TEXT NULL,
                created_by INT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_inventory_movements_variant
                    FOREIGN KEY (variant_id) REFERENCES product_variants(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_inventory_movements_warehouse
                    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_inventory_movements_location
                    FOREIGN KEY (location_id) REFERENCES warehouse_locations(id)
                    ON DELETE SET NULL,
                CONSTRAINT fk_inventory_movements_user
                    FOREIGN KEY (created_by) REFERENCES users(id)
                    ON DELETE SET NULL,
                KEY idx_inventory_movements_reference (reference_type, reference_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | CUSTOMERS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS customers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                external_customer_ref VARCHAR(255) NULL,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NULL,
                phone VARCHAR(50) NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                KEY idx_customers_email (email),
                KEY idx_customers_phone (phone)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS customer_addresses (
                id INT AUTO_INCREMENT PRIMARY KEY,
                customer_id INT NOT NULL,
                address_type ENUM('billing','shipping','other') NOT NULL DEFAULT 'shipping',
                full_name VARCHAR(255) NULL,
                phone VARCHAR(50) NULL,
                address_line_1 VARCHAR(255) NOT NULL,
                address_line_2 VARCHAR(255) NULL,
                city VARCHAR(100) NULL,
                state VARCHAR(100) NULL,
                postal_code VARCHAR(20) NULL,
                country VARCHAR(100) NULL,
                is_default TINYINT(1) NOT NULL DEFAULT 0,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_customer_addresses_customer
                    FOREIGN KEY (customer_id) REFERENCES customers(id)
                    ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | ORDERS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_number_internal VARCHAR(100) NOT NULL UNIQUE,
                integration_id INT NULL,
                external_order_id VARCHAR(255) NULL,
                channel_name VARCHAR(100) NULL,
                channel_order_number VARCHAR(255) NULL,
                customer_id INT NULL,
                warehouse_id INT NULL,
                billing_address_id INT NULL,
                shipping_address_id INT NULL,
                currency VARCHAR(10) NOT NULL DEFAULT 'PKR',
                subtotal DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                shipping_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                discount_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                tax_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                total_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                payment_status ENUM('pending','paid','partial','failed','refunded') NOT NULL DEFAULT 'pending',
                order_status ENUM('draft','pending','confirmed','processing','packed','shipped','delivered','cancelled','returned') NOT NULL DEFAULT 'pending',
                fulfillment_status ENUM('unfulfilled','partially_fulfilled','fulfilled','cancelled') NOT NULL DEFAULT 'unfulfilled',
                shipment_status ENUM('not_shipped','booked','in_transit','delivered','failed','returned') NOT NULL DEFAULT 'not_shipped',
                notes TEXT NULL,
                order_date TIMESTAMP NULL,
                imported_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_orders_customer
                    FOREIGN KEY (customer_id) REFERENCES customers(id)
                    ON DELETE SET NULL,
                CONSTRAINT fk_orders_warehouse
                    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
                    ON DELETE SET NULL,
                CONSTRAINT fk_orders_billing_address
                    FOREIGN KEY (billing_address_id) REFERENCES customer_addresses(id)
                    ON DELETE SET NULL,
                CONSTRAINT fk_orders_shipping_address
                    FOREIGN KEY (shipping_address_id) REFERENCES customer_addresses(id)
                    ON DELETE SET NULL,
                KEY idx_orders_external_order (integration_id, external_order_id),
                KEY idx_orders_channel_number (channel_name, channel_order_number),
                KEY idx_orders_status (order_status),
                KEY idx_orders_order_date (order_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS order_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                product_id INT NULL,
                variant_id INT NULL,
                sku VARCHAR(100) NULL,
                title VARCHAR(255) NOT NULL,
                quantity_ordered INT NOT NULL DEFAULT 0,
                quantity_allocated INT NOT NULL DEFAULT 0,
                quantity_picked INT NOT NULL DEFAULT 0,
                quantity_packed INT NOT NULL DEFAULT 0,
                quantity_shipped INT NOT NULL DEFAULT 0,
                unit_price DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                discount_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                tax_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                total_amount DECIMAL(14,2) NOT NULL DEFAULT 0.00,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_order_items_order
                    FOREIGN KEY (order_id) REFERENCES orders(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_order_items_product
                    FOREIGN KEY (product_id) REFERENCES products(id)
                    ON DELETE SET NULL,
                CONSTRAINT fk_order_items_variant
                    FOREIGN KEY (variant_id) REFERENCES product_variants(id)
                    ON DELETE SET NULL,
                KEY idx_order_items_sku (sku)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | FULFILLMENT / PICKING
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS fulfillment_batches (
                id INT AUTO_INCREMENT PRIMARY KEY,
                batch_no VARCHAR(100) NOT NULL UNIQUE,
                warehouse_id INT NOT NULL,
                batch_status ENUM('draft','assigned','picking','picked','packing','completed','cancelled') NOT NULL DEFAULT 'draft',
                assigned_to INT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_fulfillment_batches_warehouse
                    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_fulfillment_batches_user
                    FOREIGN KEY (assigned_to) REFERENCES users(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS pick_lists (
                id INT AUTO_INCREMENT PRIMARY KEY,
                batch_id INT NULL,
                order_id INT NOT NULL,
                warehouse_id INT NOT NULL,
                status ENUM('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
                picker_user_id INT NULL,
                started_at TIMESTAMP NULL,
                completed_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_pick_lists_batch
                    FOREIGN KEY (batch_id) REFERENCES fulfillment_batches(id)
                    ON DELETE SET NULL,
                CONSTRAINT fk_pick_lists_order
                    FOREIGN KEY (order_id) REFERENCES orders(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_pick_lists_warehouse
                    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_pick_lists_picker
                    FOREIGN KEY (picker_user_id) REFERENCES users(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS pick_list_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                pick_list_id INT NOT NULL,
                order_item_id INT NOT NULL,
                variant_id INT NOT NULL,
                location_id INT NULL,
                quantity_required INT NOT NULL DEFAULT 0,
                quantity_picked INT NOT NULL DEFAULT 0,
                status ENUM('pending','picked','short','cancelled') NOT NULL DEFAULT 'pending',
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_pick_list_items_pick_list
                    FOREIGN KEY (pick_list_id) REFERENCES pick_lists(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_pick_list_items_order_item
                    FOREIGN KEY (order_item_id) REFERENCES order_items(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_pick_list_items_variant
                    FOREIGN KEY (variant_id) REFERENCES product_variants(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_pick_list_items_location
                    FOREIGN KEY (location_id) REFERENCES warehouse_locations(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | PACKING
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS packing_lists (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                warehouse_id INT NOT NULL,
                packer_user_id INT NULL,
                package_count INT NOT NULL DEFAULT 1,
                total_weight DECIMAL(12,3) NULL,
                status ENUM('pending','packing','packed','cancelled') NOT NULL DEFAULT 'pending',
                packed_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_packing_lists_order
                    FOREIGN KEY (order_id) REFERENCES orders(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_packing_lists_warehouse
                    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_packing_lists_user
                    FOREIGN KEY (packer_user_id) REFERENCES users(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS packages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                packing_list_id INT NOT NULL,
                package_no VARCHAR(100) NOT NULL,
                length DECIMAL(12,2) NULL,
                width DECIMAL(12,2) NULL,
                height DECIMAL(12,2) NULL,
                weight DECIMAL(12,3) NULL,
                label_url VARCHAR(500) NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_packages_packing_list
                    FOREIGN KEY (packing_list_id) REFERENCES packing_lists(id)
                    ON DELETE CASCADE,
                UNIQUE KEY uniq_package_no_per_packing (packing_list_id, package_no)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | SHIPMENTS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS shipments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                package_id INT NULL,
                courier_account_id INT NULL,
                shipment_number VARCHAR(100) NOT NULL UNIQUE,
                tracking_number VARCHAR(255) NULL,
                airway_bill VARCHAR(255) NULL,
                service_type VARCHAR(100) NULL,
                shipment_status ENUM('draft','booked','manifested','picked_up','in_transit','out_for_delivery','delivered','failed','returned','cancelled') NOT NULL DEFAULT 'draft',
                booked_at TIMESTAMP NULL,
                dispatched_at TIMESTAMP NULL,
                delivered_at TIMESTAMP NULL,
                last_tracking_sync_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_shipments_order
                    FOREIGN KEY (order_id) REFERENCES orders(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_shipments_package
                    FOREIGN KEY (package_id) REFERENCES packages(id)
                    ON DELETE SET NULL,
                KEY idx_shipments_tracking_number (tracking_number),
                KEY idx_shipments_airway_bill (airway_bill),
                KEY idx_shipments_status (shipment_status)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS shipment_tracking_events (
                id INT AUTO_INCREMENT PRIMARY KEY,
                shipment_id INT NOT NULL,
                status_code VARCHAR(100) NULL,
                status_text VARCHAR(255) NOT NULL,
                event_time TIMESTAMP NULL,
                location VARCHAR(255) NULL,
                raw_payload_json LONGTEXT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_shipment_tracking_events_shipment
                    FOREIGN KEY (shipment_id) REFERENCES shipments(id)
                    ON DELETE CASCADE,
                KEY idx_tracking_events_shipment_time (shipment_id, event_time)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | RETURNS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS returns (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                shipment_id INT NULL,
                return_type ENUM('return','exchange','refund') NOT NULL DEFAULT 'return',
                reason TEXT NULL,
                return_status ENUM('requested','approved','rejected','received','restocked','closed') NOT NULL DEFAULT 'requested',
                requested_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                received_at TIMESTAMP NULL,
                closed_at TIMESTAMP NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_returns_order
                    FOREIGN KEY (order_id) REFERENCES orders(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_returns_shipment
                    FOREIGN KEY (shipment_id) REFERENCES shipments(id)
                    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS return_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                return_id INT NOT NULL,
                order_item_id INT NOT NULL,
                quantity INT NOT NULL DEFAULT 1,
                resolution ENUM('refund','replace','restock','discard') NOT NULL DEFAULT 'refund',
                notes TEXT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_return_items_return
                    FOREIGN KEY (return_id) REFERENCES returns(id)
                    ON DELETE CASCADE,
                CONSTRAINT fk_return_items_order_item
                    FOREIGN KEY (order_item_id) REFERENCES order_items(id)
                    ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

         $pdo->exec("
            CREATE TABLE IF NOT EXISTS customer_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NULL,
    group_type ENUM('static','dynamic') NOT NULL DEFAULT 'static',
    color VARCHAR(30) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");




    $pdo->exec("
                  
    CREATE TABLE IF NOT EXISTS customer_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NULL,
    group_type ENUM('static','dynamic') NOT NULL DEFAULT 'static',
    color VARCHAR(30) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOGS
        |--------------------------------------------------------------------------
        */
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS activity_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                action VARCHAR(150) NOT NULL,
                entity_type VARCHAR(100) NOT NULL,
                entity_id INT NULL,
                details_json LONGTEXT NULL,
                ip_address VARCHAR(45) NULL,
                user_agent TEXT NULL,
                created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_activity_logs_user
                    FOREIGN KEY (user_id) REFERENCES users(id)
                    ON DELETE SET NULL,
                KEY idx_activity_logs_entity (entity_type, entity_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");

    } catch (Throwable $e) {
        throw new Exception('Tenant table creation failed: ' . $e->getMessage());
    }
}