-- =========================================================
-- Glitch Tech — WordPress User Cleanup
-- Run in phpMyAdmin > theglitc_wp406 > SQL tab
--
-- STEP 1: Run the SELECT to see all users first
-- STEP 2: Confirm the usernames to keep
-- STEP 3: Run the DELETE (edit login names as needed)
-- =========================================================

-- STEP 1: See all current users
SELECT ID, user_login, user_email, display_name, user_registered
FROM wpkx_users
ORDER BY ID;

-- =========================================================
-- STEP 2: DELETE all users except the two admins
-- Edit the IN(...) list with the exact user_login values
-- from the SELECT result above before running.
-- =========================================================

-- Delete usermeta first (foreign key safety)
DELETE FROM wpkx_usermeta
WHERE user_id NOT IN (
    SELECT ID FROM wpkx_users
    WHERE user_login IN ('manisamg', 'rabimoktan')
       OR user_email  IN ('manisamg@gmail.com', 'rabi@theglitchtech.com')
);

-- Then delete the users
DELETE FROM wpkx_users
WHERE user_login NOT IN ('manisamg', 'rabimoktan')
  AND user_email NOT IN ('manisamg@gmail.com', 'rabi@theglitchtech.com');

-- STEP 3: Verify — should show only 2 rows
SELECT ID, user_login, user_email, display_name FROM wpkx_users;
