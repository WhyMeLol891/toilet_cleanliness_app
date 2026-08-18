SELECT 
    ts.id AS session_id,
    u.username,
    t.name AS toilet_name,
    ts.check_in_time,
    ts.check_in_comment,
    ts.check_out_time,
    ts.check_out_comment,
    ts.status,
    GROUP_CONCAT(IF(sp.photo_type = 'check_in', sp.image_path, NULL)) AS check_in_photos,
    GROUP_CONCAT(IF(sp.photo_type = 'check_out', sp.image_path, NULL)) AS check_out_photos
FROM toilet_sessions ts
JOIN users u ON ts.user_id = u.id
JOIN toilets t ON ts.toilet_id = t.id
LEFT JOIN session_photos sp ON ts.id = sp.session_id
WHERE ts.toilet_id = :toilet_id
GROUP BY ts.id
ORDER BY ts.check_in_time DESC;