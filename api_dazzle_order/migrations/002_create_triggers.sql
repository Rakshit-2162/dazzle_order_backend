-- =====================================
-- Migration: Create Triggers for Order Items
-- Purpose: Keep purchase_order_master.total_qty in sync
-- =====================================

-- Drop triggers if they already exist (to avoid duplicates when re-running)
DROP TRIGGER IF EXISTS trg_after_insert_purchase_order_item;
DROP TRIGGER IF EXISTS trg_after_update_purchase_order_item;
DROP TRIGGER IF EXISTS trg_after_delete_purchase_order_item;

-- ================================
-- Trigger: After Insert on purchase_order_items
-- ================================
DELIMITER $$
CREATE TRIGGER trg_after_insert_purchase_order_item
AFTER INSERT ON purchase_order_items
FOR EACH ROW
BEGIN
    UPDATE purchase_order_master
    SET total_qty = total_qty + NEW.qty
    WHERE order_id = NEW.order_id;
END$$
DELIMITER ;

-- ================================
-- Trigger: After Update on purchase_order_items
-- ================================
DELIMITER $$
CREATE TRIGGER trg_after_update_purchase_order_item
AFTER UPDATE ON purchase_order_items
FOR EACH ROW
BEGIN
    UPDATE purchase_order_master
    SET total_qty = total_qty - OLD.qty + NEW.qty
    WHERE order_id = NEW.order_id;
END$$
DELIMITER ;

-- ================================
-- Trigger: After Delete on purchase_order_items
-- ================================
DELIMITER $$
CREATE TRIGGER trg_after_delete_purchase_order_item
AFTER DELETE ON purchase_order_items
FOR EACH ROW
BEGIN
    UPDATE purchase_order_master
    SET total_qty = total_qty - OLD.qty
    WHERE order_id = OLD.order_id;
END$$
DELIMITER ;
