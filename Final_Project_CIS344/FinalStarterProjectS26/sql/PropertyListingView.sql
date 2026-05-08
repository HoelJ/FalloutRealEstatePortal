CREATE VIEW PropertyListingView AS
SELECT Properties.title, Properties.propertyType, Properties.city, Properties.price, Properties.status, Users.userName
FROM Properties
JOIN Users ON Properties.agentId = Users.userId;
