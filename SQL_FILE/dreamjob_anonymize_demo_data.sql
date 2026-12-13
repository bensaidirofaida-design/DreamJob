-- Anonymize the local DreamJob demo database without changing its schema or row relationships.
-- Back up the database before running this script. It invalidates existing account passwords.

START TRANSACTION;

UPDATE reviews AS r
LEFT JOIN users AS u ON u.username = r.username
SET
  r.username = CASE
    WHEN u.id IS NULL THEN CONCAT('DreamJob Member ', r.id)
    ELSE CASE u.id
      WHEN 7 THEN 'Northstar Creative'
      WHEN 8 THEN 'Maya Carter'
      WHEN 15 THEN 'Mia Bennett'
      WHEN 16 THEN 'Cedar Peak Technologies'
      WHEN 17 THEN 'Noah Carter'
      WHEN 19 THEN 'Ava Brooks'
      WHEN 20 THEN 'Liam Patel'
      WHEN 22 THEN 'Brightline Analytics'
      WHEN 23 THEN 'Zoe Morgan'
      WHEN 24 THEN 'Ethan Reed'
      WHEN 25 THEN 'Sofia Ellis'
      WHEN 26 THEN 'Lucas Parker'
      WHEN 27 THEN 'Maple & Stone Group'
      WHEN 28 THEN 'Harper Kim'
      WHEN 29 THEN 'Juniper Ridge Labs'
      ELSE CONCAT('DreamJob ', IF(LOWER(u.type) = 'company', 'Employer ', 'Member '), u.id)
    END
  END,
  r.review = CASE MOD(r.id, 3)
    WHEN 0 THEN 'The platform made it easy to find relevant opportunities and keep my applications organized.'
    WHEN 1 THEN 'A straightforward experience for discovering roles and connecting with employers.'
    ELSE 'The clear job details helped me understand each opportunity before applying.'
  END;

UPDATE users
SET
  username = CASE id
    WHEN 7 THEN 'Northstar Creative'
    WHEN 8 THEN 'Maya Carter'
    WHEN 15 THEN 'Mia Bennett'
    WHEN 16 THEN 'Cedar Peak Technologies'
    WHEN 17 THEN 'Noah Carter'
    WHEN 19 THEN 'Ava Brooks'
    WHEN 20 THEN 'Liam Patel'
    WHEN 22 THEN 'Brightline Analytics'
    WHEN 23 THEN 'Zoe Morgan'
    WHEN 24 THEN 'Ethan Reed'
    WHEN 25 THEN 'Sofia Ellis'
    WHEN 26 THEN 'Lucas Parker'
    WHEN 27 THEN 'Maple & Stone Group'
    WHEN 28 THEN 'Harper Kim'
    WHEN 29 THEN 'Juniper Ridge Labs'
    ELSE CONCAT('DreamJob ', IF(LOWER(type) = 'company', 'Employer ', 'Member '), id)
  END,
  email = CONCAT(IF(LOWER(type) = 'company', 'employer', 'member'), LPAD(id, 3, '0'), '@dreamjob.example'),
  tel = '',
  mypassword = '!',
  img = '',
  cv = '',
  title = CASE
    WHEN LOWER(type) = 'company' THEN 'Employer profile'
    ELSE CASE MOD(id, 5)
      WHEN 0 THEN 'Software Engineer'
      WHEN 1 THEN 'Product Designer'
      WHEN 2 THEN 'Project Coordinator'
      WHEN 3 THEN 'Data Analyst'
      ELSE 'Operations Specialist'
    END
  END,
  bio = CASE
    WHEN LOWER(type) = 'company' THEN 'A sample employer profile created for the DreamJob demo environment.'
    ELSE 'A sample professional profile highlighting skills, experience, and career interests.'
  END,
  facebook = '',
  twitter = '',
  linkedin = '';

UPDATE reviews AS r
LEFT JOIN users AS u ON u.username = r.username
SET r.username = (
  SELECT demo_user.username
  FROM users AS demo_user
  WHERE LOWER(demo_user.type) = 'worker'
  ORDER BY demo_user.id
  LIMIT 1
)
WHERE u.id IS NULL;

UPDATE jobs AS j
LEFT JOIN users AS u ON u.id = j.company_id AND LOWER(u.type) = 'company'
SET
  j.job_title = CASE
    WHEN LOWER(j.job_title) LIKE '%ingenieur%' OR LOWER(j.job_title) LIKE '%civil%' THEN 'Civil Engineer'
    WHEN LOWER(j.job_title) LIKE '%comptable%' OR LOWER(j.job_title) LIKE '%accountant%' THEN 'Accountant'
    WHEN LOWER(j.job_title) LIKE '%architect%' THEN 'Architect'
    WHEN LOWER(j.job_title) LIKE '%securite%' OR LOWER(j.job_title) LIKE '%security%' THEN 'Security Officer'
    WHEN LOWER(j.job_title) LIKE '%developer%' THEN 'Web Developer'
    ELSE j.job_title
  END,
  j.job_type = CASE
    WHEN LOWER(j.job_type) LIKE '%flexible%' THEN 'Flexible'
    WHEN LOWER(j.job_type) LIKE '%part time%' THEN 'Part Time'
    ELSE 'Full Time'
  END,
  j.gender = 'Any',
  j.application_deadline = DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 30 DAY), '%d-%m-%Y'),
  j.company_name = COALESCE(u.username, CONCAT('DreamJob Employer ', j.company_id)),
  j.company_email = COALESCE(u.email, CONCAT('employer', LPAD(j.company_id, 3, '0'), '@dreamjob.example')),
  j.job_description = 'Join a collaborative team creating practical solutions for clients and communities. The successful candidate will contribute to shared goals and deliver reliable work.',
  j.responsibilities = 'Collaborate with colleagues; complete role-related tasks; communicate progress; follow company policies and quality standards.',
  j.education_experience = 'Relevant education or equivalent practical experience. Role-specific requirements are discussed during the interview process.',
  j.other_benifits = 'Compensation and benefits are discussed during the interview process.';

UPDATE job_applications AS a
LEFT JOIN jobs AS current_job ON current_job.id = a.job_id
JOIN (
  SELECT company_id, MIN(id) AS replacement_job_id
  FROM jobs
  GROUP BY company_id
) AS available_jobs ON available_jobs.company_id = a.company_id
SET a.job_id = available_jobs.replacement_job_id
WHERE current_job.id IS NULL;

UPDATE job_applications AS a
LEFT JOIN users AS u ON u.id = a.worker_id
LEFT JOIN jobs AS j ON j.id = a.job_id
SET
  a.username = COALESCE(u.username, CONCAT('DreamJob Member ', a.worker_id)),
  a.email = COALESCE(u.email, CONCAT('member', LPAD(a.worker_id, 3, '0'), '@dreamjob.example')),
  a.cv = '',
  a.job_title = COALESCE(j.job_title, a.job_title),
  a.company_id = COALESCE(j.company_id, a.company_id);

UPDATE faq
SET
  fname = CASE MOD(id, 4)
    WHEN 0 THEN 'Taylor'
    WHEN 1 THEN 'Jordan'
    WHEN 2 THEN 'Riley'
    ELSE 'Casey'
  END,
  lname = CASE MOD(id, 4)
    WHEN 0 THEN 'Reed'
    WHEN 1 THEN 'Blake'
    WHEN 2 THEN 'Morgan'
    ELSE 'Ellis'
  END,
  email = CONCAT('visitor', LPAD(id, 3, '0'), '@dreamjob.example'),
  subject = 'General question',
  message = 'This sample inquiry is included for local demonstration purposes. No response is required.';

UPDATE searches
SET keyword = CASE MOD(id, 5)
  WHEN 0 THEN 'Software Engineer'
  WHEN 1 THEN 'Product Designer'
  WHEN 2 THEN 'Data Analyst'
  WHEN 3 THEN 'Project Coordinator'
  ELSE 'Customer Success'
END;

UPDATE admins
SET
  adminname = CASE id
    WHEN 1 THEN 'Morgan Lee'
    WHEN 2 THEN 'Avery Reed'
    WHEN 3 THEN 'Jordan Blake'
    ELSE CONCAT('DreamJob Admin ', id)
  END,
  email = CONCAT('admin', LPAD(id, 3, '0'), '@dreamjob.example'),
  mypassword = '!';

SET @dreamjob_image_column = IF(
  EXISTS(
    SELECT 1
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'jobs'
      AND column_name = 'company_image'
  ),
  'company_image',
  'jobimg'
);
SET @dreamjob_clear_image_sql = CONCAT('UPDATE `jobs` SET `', @dreamjob_image_column, '` = ''''');
PREPARE dreamjob_clear_image_statement FROM @dreamjob_clear_image_sql;
EXECUTE dreamjob_clear_image_statement;
DEALLOCATE PREPARE dreamjob_clear_image_statement;

COMMIT;
