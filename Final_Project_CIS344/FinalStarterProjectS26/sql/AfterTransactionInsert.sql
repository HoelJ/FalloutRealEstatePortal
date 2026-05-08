
DELIMITER O_O
CREATE TRIGGER AfterTransactionInsert
AFTER INSERT ON Transactions
FOR EACH ROW
BEGIN
    IF (NEW.transactionType = 'sale')
    THEN
    UPDATE Properties
    SET status = 'sold'
    WHERE propertyId = NEW.propertyId;

    ELSEIF (NEW.transactionType = 'rental')
    THEN
    UPDATE Properties
    SET status = 'rented'
    WHERE propertyId = NEW.PropertyId;
    END IF;
END;
O_O
DELIMITER ;