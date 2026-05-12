-- TotalSales — Required DML Queries
-- Database Systems Course Report
-- Each query demonstrates a specific SQL concept used in the project.

-- ============================================================
-- Query 1: Subquery
-- Find all auction items that have received at least one bid
-- higher than the overall average bid amount across all auctions.
-- ============================================================
SELECT
    i.id        AS item_id,
    i.title     AS item_title,
    i.category,
    a.current_bid,
    a.end_time
FROM auctions a
JOIN items i ON a.item_id = i.id
WHERE a.id IN (
    SELECT DISTINCT auction_id
    FROM bids
    WHERE amount > (SELECT AVG(amount) FROM bids)
)
ORDER BY a.current_bid DESC;


-- ============================================================
-- Query 2: JOIN
-- List all completed transactions with the buyer's username,
-- the seller's username, the item title, and the amount paid.
-- ============================================================
SELECT
    t.id            AS transaction_id,
    buyer.username  AS buyer,
    seller.username AS seller,
    i.title         AS item_title,
    t.amount        AS price_paid,
    t.type          AS sale_type,
    t.created_at    AS sold_at
FROM transactions t
JOIN users  buyer  ON t.buyer_id  = buyer.id
JOIN users  seller ON t.seller_id = seller.id
JOIN items  i      ON t.item_id   = i.id
ORDER BY t.created_at DESC;


-- ============================================================
-- Query 3: GROUP BY
-- Show each seller's total number of items they have sold
-- and their total earnings from those transactions.
-- ============================================================
SELECT
    u.username                  AS seller,
    COUNT(t.id)                 AS total_sales,
    SUM(t.amount)               AS total_earnings,
    ROUND(AVG(t.amount), 2)     AS avg_sale_price
FROM transactions t
JOIN users u ON t.seller_id = u.id
GROUP BY t.seller_id, u.username
ORDER BY total_earnings DESC;


-- ============================================================
-- Query 4: Date Function
-- List all active auctions that are ending within the next
-- 7 days, so buyers can see what needs urgent attention.
-- ============================================================
SELECT
    a.id            AS auction_id,
    i.title         AS item_title,
    i.category,
    a.start_price,
    a.current_bid,
    a.end_time,
    DATEDIFF(a.end_time, NOW()) AS days_remaining
FROM auctions a
JOIN items i ON a.item_id = i.id
WHERE a.status = 'active'
  AND a.end_time BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 7 DAY)
ORDER BY a.end_time ASC;


-- ============================================================
-- Query 5: Character Function
-- Show all sellers in uppercase along with their average
-- star rating so buyers can quickly evaluate reputation.
-- ============================================================
SELECT
    UPPER(u.username)           AS seller_name,
    COUNT(r.id)                 AS total_ratings,
    ROUND(AVG(r.stars), 1)      AS avg_rating
FROM users u
LEFT JOIN ratings r ON u.id = r.seller_id
WHERE u.role = 'seller'
GROUP BY u.id, u.username
ORDER BY avg_rating DESC;
