DELIMITER O_O
CREATE PROCEDURE ProcessTransaction(
        IN procPropertyId INT,
        IN procUserId INT,
        IN procTransactionType ENUM('sale','rental'),
        IN procAmount DECIMAL(12,2) 
)
BEGIN
    INSERT INTO Transactions (propertyId, userId, transactionType, amount)
    VALUES (procPropertyId, procUserId, procTransactionType, procAmount);
    END O_O
DELIMITER ;