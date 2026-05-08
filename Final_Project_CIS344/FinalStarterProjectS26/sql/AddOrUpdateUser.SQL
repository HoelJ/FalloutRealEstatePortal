DELIMITER O_O

CREATE PROCEDURE AddOrUpdateUser(
    IN procUserId INT,
    IN procUserName VARCHAR(50),
    IN procContactInfo VARCHAR(200),
    IN procPasswordHash VARCHAR(255)
)
BEGIN
    -- 1. Check existence using the parameter
    IF EXISTS (SELECT 1 FROM Users WHERE userId = procUserId) THEN
        -- 2. Update ONLY the data columns
        UPDATE Users
        SET userName = procUserName,
            contactInfo = procContactInfo,
            passwordHash = procPasswordHash
        WHERE userId = procUserId;
    ELSE
        -- 3. If new, insert everything
        INSERT INTO Users (userId, userName, contactInfo, passwordHash)
        VALUES (procUserId, procUserName, procContactInfo, procPasswordHash);
    END IF; 
END O_O

DELIMITER ;
