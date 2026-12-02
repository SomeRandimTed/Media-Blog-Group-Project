-- Media Blog: fictional development data for MySQL / MariaDB.
-- 100 demo users, 120 threads (30 per section), all users write at least one thread.
-- Existing sections required: 1=General, 2=News, 3=Movies, 4=Games.
-- Expected schema: users(id,username,email,password,bio,created_at),
-- threads(id,section_id,user_id,title,content,reference_url,created_at).
-- Usernames have the demo_ prefix; email addresses use example.test (not real).
-- Login password for every demo account: DemoPass2026! (bcrypt hashes).
-- Titles use actual database IDs: <thread_id> | <user_id> | Original title.
-- Load once into a development database. Inserts only; no tables or data are deleted.
-- Comments and sections are not populated or modified.
-- Use the media_blog database as the import target.

SET NAMES utf8mb4;
START TRANSACTION;

-- Demo user 1: demo_amberNotes
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_amberNotes', 'demo_ambernotes@example.test', '$2y$10$ta2Xhg/1tjWd0vHcXiBSB.vKDCl7lXDNBfMuZtSqVxqjvzEPPe9xa', NULL, '2026-06-19 23:40:27');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Favorite books to reread when you feel burnt out', 'I tend to go back to familiar mysteries when I don''t have the energy to tackle something new. It''s nice knowing the plot and noticing small details I missed the first time. What book has that effect for you?', NULL, '2026-10-19 23:04:51');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 2: demo_miloReads
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_miloReads', 'demo_miloreads@example.test', '$2y$10$0oPDemqY6xPSuEsTY/LTguAEkz4h.UZjiINxRrR8DzAzNwSA7dWbK', 'Learning new hobbies slowly and enjoying the process.', '2026-07-16 19:26:14');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'My calendar looks busy but I accomplish very little', 'I''ve noticed I fill every day with vague tasks and then avoid the ones that matter. Trying to pick one concrete task each morning this week. Curious whether anyone has a simple planning routine that stuck.', NULL, '2026-10-03 19:54:49');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 3: demo_paperJules
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_paperJules', 'demo_paperjules@example.test', '$2y$10$qBBNUzQrm0Ie4S9cEzXI9Oyxo/HOKlM1wJPTjHbMiVwSFvwtPO8BK', 'Making things, fixing things, and occasionally breaking things.', '2026-06-27 20:56:14');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Old notebooks are basically time capsules', 'Found a notebook from my first year of college with half-written goals, doodles and terrible schedules. Some parts were embarrassing, but it was nice seeing how far I''ve come. I think I''ll keep a few rather than throw them away.', NULL, '2026-09-04 05:11:38');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 4: demo_noraBytes
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_noraBytes', 'demo_norabytes@example.test', '$2y$10$X2IXvNDD6v7ytVX.MMRF2ezqSpGBb5oeA/pbfQ/HGKTfvlG0Ga4ai', 'Curious about cities, public services and the stories behind the numbers.', '2026-07-02 05:44:10');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'How do you avoid reading the same headline everywhere?', 'My news feed keeps showing the same story from different sites, often with nearly identical headlines. I want a better mix of local coverage, long-form reporting and international perspectives instead of ten versions of one update.', NULL, '2026-11-04 04:31:01');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Switching from endless tabs to a bookmark system', 'I closed about eighty browser tabs last night and saved the ones I actually needed. The weird part is that I don''t miss most of them. I''m experimenting with a simple folder for things to read this week.', NULL, '2026-08-31 02:04:51');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 5: demo_eliAtDusk
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_eliAtDusk', 'demo_eliatdusk@example.test', '$2y$10$/fzc6pVeBFGx8vNtc.AZwu3EDEqYqmsAQ9CVxmXyt1obNDGNBe262', 'Playing games, tinkering with settings and adding things to my backlog.', '2026-06-29 01:04:58');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Learning game development through a simple prototype', 'I finally made a little character move around a blank room. It is nowhere near a finished game, but collision was more complicated than expected. I''m beginning to appreciate how much work is hidden behind seemingly simple mechanics.', NULL, '2026-09-30 05:31:21');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'A question about fixed camera angles in older games', 'I used to find fixed cameras awkward, but now I appreciate how they can make a hallway feel ominous. It is interesting how a limitation can also become a deliberate artistic choice.', NULL, '2026-09-03 11:36:57');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 6: demo_pixelRae
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_pixelRae', 'demo_pixelrae@example.test', '$2y$10$20Bx8l5SMC3yVZ6CGxTt5ueJtTfPVxq933aV6HeuNiKk.3jIxzHZm', 'Playing games, tinkering with settings and adding things to my backlog.', '2026-06-26 05:59:48');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'A tiny mod that improved accessibility', 'I installed a community mod that made small interface text easier to read and it completely changed my experience with an older game. Simple improvements can genuinely matter more than ambitious graphical overhauls.', NULL, '2026-09-05 11:02:49');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'A question about directors'' cuts', 'I generally watch the theatrical version first, but sometimes the extended cut changes the pacing significantly. What movie do you think genuinely benefits from watching the longer version, rather than simply adding more scenes?', NULL, '2026-10-25 05:06:49');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 7: demo_teaAndToby
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_teaAndToby', 'demo_teaandtoby@example.test', '$2y$10$AZwKSWmdHBKUo981R7WsAea5EjPuHxwTAYgND8x8/VZeFtYNCEuyW', 'Sometimes I watch a movie twice just to catch the small details.', '2026-07-09 15:58:58');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Animated films that are worth watching for the backgrounds alone', 'The painted environments in older animation can make a city or forest feel like a real place. I especially love when you can pause during a quiet shot and see clues about the people who live there.', NULL, '2026-08-14 21:26:50');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 8: demo_lunaStacks
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_lunaStacks', 'demo_lunastacks@example.test', '$2y$10$gIizO3Ci4CjIH2DNi1UIDOBVxW1jg.h7J6Iyvd3a85387Ar/bBB12', 'Drawn to character-driven stories and interesting cinematography.', '2026-07-19 02:00:24');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'A thriller without a traditional villain', 'Some of the most unsettling stories I''ve seen come from characters misunderstanding each other rather than being chased by a monster. I find that kind of tension harder to predict and would love recommendations.', NULL, '2026-10-01 11:56:26');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 9: demo_foxHarper
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_foxHarper', 'demo_foxharper@example.test', '$2y$10$iaWutRkH0fIk4AmN7h83zelFzCCWTMHRykn3yPnsch40Ps.0kEt.S', 'Mostly interested in single-player adventures and cooperative games.', '2026-07-04 05:50:15');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Favorite games that use environmental storytelling', 'I love noticing worn-out equipment, barricades and personal objects that explain what happened without a cutscene. It is fun reconstructing a history from the spaces in a game.', NULL, '2026-11-11 07:26:04');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'A small appreciation for long-form reporting', 'I spent half an hour with an article that followed a local business through several months of changes. It was much more illuminating than a quick headline. I wish my feed made these slower stories easier to discover.', NULL, '2026-08-01 10:07:14');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 10: demo_ivyNorth
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_ivyNorth', 'demo_ivynorth@example.test', '$2y$10$eRAfEjEvipos5a9Xi35DlOuaKyqUzuhcnbQkpSMBF9dAi0mB0XZ36', NULL, '2026-06-10 22:41:22');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Looking for a mystery that does not rely on jump scares', 'I enjoy a tense atmosphere but would rather solve a puzzle alongside the characters than spend two hours waiting for a loud noise. Something in the spirit of a slow investigative thriller would be perfect.', NULL, '2026-08-25 08:36:33');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 11: demo_greySam
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_greySam', 'demo_greysam@example.test', '$2y$10$a4Gzuhz04WIuMV.7zVbNc.L.fc/06KZQm/oeF3PF8oHT5xOB8sR0m', 'Making things, fixing things, and occasionally breaking things.', '2026-06-28 12:39:36');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'A small desk upgrade that actually made a difference', 'I moved my monitor onto a stack of old textbooks and finally stopped hunching over. Not exactly a glamorous setup but my desk feels much nicer now. What cheap upgrades have you found useful?', NULL, '2026-10-03 20:55:54');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 12: demo_mintKai
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_mintKai', 'demo_mintkai@example.test', '$2y$10$vPikHZt2xWqiCqDuXTqkqeY.fFMryEvh3uBX4llPqo.fFpUAVphd.', 'Movie night is usually my favorite part of the week.', '2026-07-23 10:34:52');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'A cinematography detail I can''t stop thinking about', 'In some films a room tells you exactly how isolated a character feels before anyone says a word. I''ve been paying more attention to empty spaces and framing lately. It makes rewatching familiar movies much more interesting.', NULL, '2026-08-01 14:07:22');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Looking for a horror game with strong atmosphere', 'I really enjoy unsettling environments, strange sound effects and the uncertainty of exploring an unfamiliar place. Constant chase sequences become tiring for me. Any recommendations where exploration is a major part of the experience?', NULL, '2026-09-23 05:25:53');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 13: demo_mayaWindow
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_mayaWindow', 'demo_mayawindow@example.test', '$2y$10$1ygPPn4OH4SeNGaESqlbPOuioa0oK/r6b/p9szAx/nSsigi9332hG', 'Here for movie discussions, soundtrack recommendations and hidden gems.', '2026-06-23 18:27:37');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'A good movie for a rainy afternoon', 'I was in the mood for something thoughtful without being too heavy and ended up watching Kiki''s Delivery Service. The small details of the town and the everyday routines were exactly what I needed.', NULL, '2026-09-17 08:29:07');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 14: demo_riverFinn
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_riverFinn', 'demo_riverfinn@example.test', '$2y$10$7KCYcrH.iCNQrX8iwexd5.l9f/lNZgULZfYHrHN7TS3mtX2AVuTVW', 'Learning new hobbies slowly and enjoying the process.', '2026-07-14 20:30:33');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Favorite meals when you have very little time', 'I used to order food whenever I got home late, but lately I''ve been making rice bowls with whatever is in the fridge. They are surprisingly good. Would love a few ideas that use one pan and don''t require five spices.', NULL, '2026-08-08 00:14:44');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Public datasets are surprisingly interesting to explore', 'I downloaded a sample of city service requests to practice using spreadsheets and ended up curious about the patterns. It made me appreciate how much local journalism involves turning messy records into something understandable.', NULL, '2026-08-30 22:45:10');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 15: demo_clemWrites
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_clemWrites', 'demo_clemwrites@example.test', '$2y$10$Vrz.OgrLjF7mLsEnrBBcoO.cjqF.y8d4ipaThCZL9LkPZAkhqy.te', 'Movie night is usually my favorite part of the week.', '2026-06-06 07:02:33');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Films that reward paying attention to background details', 'I like scenes where a tiny object or background conversation becomes important later without the camera making a huge deal out of it. It''s satisfying when clues are there for observant viewers rather than explained afterward.', NULL, '2026-08-24 20:30:41');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 16: demo_softStatic
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_softStatic', 'demo_softstatic@example.test', '$2y$10$LrMBqCFAQ3KEXK6eneGV6OqbszhpCkupjeL/iO6GR0jVtyKe0sDdq', 'Old games, strange puzzles and the occasional online match.', '2026-07-27 04:26:55');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Can a survival game be relaxing?', 'I enjoy collecting resources, organizing storage and improving a base when there isn''t constant pressure to fight. I''m curious whether others play survival games primarily for the building and routine rather than the danger.', NULL, '2026-09-03 08:23:37');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 17: demo_leoArchive
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_leoArchive', 'demo_leoarchive@example.test', '$2y$10$Cye7Jgd0ZbVZBjSgdwX/XuckOwZ66.HjhvPsyOd4FLeBGo452779y', 'Coffee, notebooks and whatever project I have forgotten to finish.', '2026-07-02 10:18:47');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'A question about sharing chores with roommates', 'We''ve been using a note on the fridge, but occasionally everyone assumes someone else is doing the dishes. Thinking of switching to alternating weekly responsibilities. What has worked for your household without making things too formal?', NULL, '2026-10-22 20:35:34');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Do you watch trailers before seeing a movie?', 'I''ve started avoiding trailers for movies I''m already interested in. I enjoyed a recent thriller much more because I had no idea where the first act would lead. On the other hand, trailers help me decide what to see with friends.', NULL, '2026-10-07 21:22:04');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 18: demo_zoeLantern
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_zoeLantern', 'demo_zoelantern@example.test', '$2y$10$vjf7o7xaWqk40ZaxYTSHSOS3bCyzFo8bBwKcnBBCmLRiP5kCgw6sC', 'Movies, animation and the occasional late-night rewatch.', '2026-07-22 16:57:17');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Revisiting The Truman Show as an adult', 'I remembered it as a clever and funny premise, but the manipulation of Truman''s ordinary life hit differently this time. The little mistakes in his world are still my favorite part of the film.', NULL, '2026-10-03 13:53:55');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 19: demo_fieldOwen
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_fieldOwen', 'demo_fieldowen@example.test', '$2y$10$9T7vSMIcKhyHIDx6BeTBsuDD7OivULtgXX2NRCFQcvpXMzvkyzMz.', NULL, '2026-07-16 06:40:37');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Favorite examples of creative sound design', 'A scene can be incredibly tense without music if the surrounding sounds are carefully chosen. I noticed this while watching a movie where a distant hum kept getting louder. It was such a simple effect and worked beautifully.', NULL, '2026-09-20 03:25:48');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Finally cleaned up my old photo folders', 'I found pictures from a road trip I completely forgot about while sorting a hard drive yesterday. Now I''m torn between organizing by year or by event. How do you keep your personal photos searchable?', NULL, '2026-08-08 09:08:51');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 20: demo_jessInFrame
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_jessInFrame', 'demo_jessinframe@example.test', '$2y$10$YtGDhfBkdY.2awBzLW5A2ukSNtaQZnKXasZ/EBukOvuE.xVKBJEla', 'Enjoying games at my own pace, one weekend at a time.', '2026-07-23 03:15:39');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Does anyone prefer smaller open worlds?', 'A compact map with distinct landmarks is much easier for me to remember than a huge area filled with markers. I like when a game trusts players to recognize places instead of constantly directing them through a minimap.', NULL, '2026-11-15 17:26:08');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 21: demo_noahMaple
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_noahMaple', 'demo_noahmaple@example.test', '$2y$10$FT8W4xcGyiEB7EKs8KH6zuqzieM/x81.cjz153SX5xxLg.fVg5DnG', 'My favorite games tend to have a great sense of atmosphere.', '2026-06-14 15:23:45');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'What game made you start keeping a handwritten map?', 'An old dungeon crawler had me drawing corridors in a notebook because its map was not particularly helpful. By the end I recognized locations without checking the map. It made exploration feel personal in a way I had forgotten.', NULL, '2026-09-11 12:55:45');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 22: demo_hazelPatch
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_hazelPatch', 'demo_hazelpatch@example.test', '$2y$10$yLE7YyQQlugs6K5RZ.gphO4nVIzRSYcW5iUyvtKyKxcBnS8yc5WNq', 'My favorite games tend to have a great sense of atmosphere.', '2026-07-01 07:22:38');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Anyone still play games on older handhelds?', 'I dusted off a handheld I hadn''t touched in years and spent the evening with a small platformer. The screen is nowhere near modern standards, but playing without notifications felt great. What older handhelds are still in your rotation?', NULL, '2026-08-31 23:29:33');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 23: demo_tessOnFilm
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_tessOnFilm', 'demo_tessonfilm@example.test', '$2y$10$bWGNur9bvttPGs2fQ4FSt.IOXzzxabvkmVrVqTfUwxM/QRHcEoQiK', 'I like learning where a story came from and how it was reported.', '2026-06-21 09:14:17');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'How do you tell if a chart in an article is misleading?', 'I saw a graph with a very narrow vertical scale that made a small change look enormous. Now I try to check the units and axes first. Any simple examples that helped you become a more careful reader?', NULL, '2026-09-28 11:25:05');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 24: demo_drewCircuit
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_drewCircuit', 'demo_drewcircuit@example.test', '$2y$10$UC7mCd.JUnd0enrT/VOxgOotOcwkTPeoUuChC5j27w146PXpODNzu', 'Reading a little bit of everything, usually with a cup of coffee.', '2026-06-09 17:27:39');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'How to separate breaking news from speculation', 'When a developing story is unclear, I find it helpful to keep a short list of confirmed details and leave everything else open. It is tempting to fill in the gaps, especially when social media moves faster than reporting.', NULL, '2026-08-03 07:38:27');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 25: demo_oliveSky
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_oliveSky', 'demo_olivesky@example.test', '$2y$10$9.keY.WzDqCpvGclOerM9Of3C6MA/Wdfo51FIKV81uZF0Nmy0dOUG', 'Old games, strange puzzles and the occasional online match.', '2026-07-06 20:18:16');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Practicing the basics in a MOBA instead of chasing wins', 'I''ve been concentrating on positioning and farming in practice matches rather than immediately worrying about winning. My decisions are starting to feel more deliberate. Small goals make each match useful even when it goes badly.', NULL, '2026-11-18 08:12:55');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 26: demo_roryBench
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_roryBench', 'demo_rorybench@example.test', '$2y$10$9XvDVDgMnuO4QodkkErxwuGlF/8Ri2AltlNl3BZZ7CndCn.ocFvXa', 'Interested in local stories, public information and thoughtful reporting.', '2026-06-20 20:28:53');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'When a headline leaves out the important number', 'I read a story about a huge percentage increase, but the actual change was from two incidents to four. Both descriptions are technically true and give very different impressions. I wish more stories put the raw figures near the top.', NULL, '2026-10-07 23:09:06');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 27: demo_caseySketch
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_caseySketch', 'demo_caseysketch@example.test', '$2y$10$6P6en6bVRFrTR2aEMnqpF.q3cCAya9.MUL.qEs7PCoo0QScHfoDSS', 'Big fan of practical advice and thoughtful discussions.', '2026-07-28 02:27:56');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'My first attempt at making bread was not a success', 'The loaf came out looking like a doorstop, but it tasted decent once toasted. I think the kitchen was too cold for the dough to rise. Going to try again next weekend without changing ten variables at once.', NULL, '2026-08-29 18:10:54');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'The quiet moments in action films are underrated', 'I recently rewatched an action movie and realized my favorite scenes were the conversations before the big set pieces. When the character relationships are well established, the action actually means something.', NULL, '2026-10-30 12:32:07');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 28: demo_aaronLoops
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_aaronLoops', 'demo_aaronloops@example.test', '$2y$10$I4X1qb2ZhyHCDmz4aJKWY.wg/6jh.lDwZYKCMb9dnWYBUSuaW7aCC', NULL, '2026-06-02 12:50:03');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Choosing which adaptation to watch first', 'When a movie is based on a book I haven''t read, I never know whether to read it before watching. Sometimes I prefer forming my own picture of the world, and sometimes the adaptation is a good invitation to the original.', NULL, '2026-10-27 17:12:57');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 29: demo_miraCloud
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_miraCloud', 'demo_miracloud@example.test', '$2y$10$9zy/31rmlqVWR7IZSp8VfOGBPWR3alUakUDjJMr1.lSiYdhcFCBD6', 'Always interested in what makes a scene work.', '2026-07-11 04:14:44');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Arrival is even better on a second viewing', 'I watched Arrival again knowing where the story was going and noticed how much care went into the little visual connections. The ending still worked for me, but the second viewing felt like a surprisingly different movie.', NULL, '2026-10-28 04:29:00');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 30: demo_renAtHome
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_renAtHome', 'demo_renathome@example.test', '$2y$10$zROQr46ew.YnvhAcP8J/vOEQGCdSagz7SE9pWvEvh.b1LQvvXU5m2', 'Following community updates and technology news when I have the time.', '2026-06-03 21:43:07');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'What should a useful morning news roundup contain?', 'I''d love a concise mix of world events, local updates and one longer story worth reading later. Most roundups I try are either too broad or have so many links that I give up before breakfast.', NULL, '2026-08-12 16:46:43');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 31: demo_wrenAndInk
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_wrenAndInk', 'demo_wrenandink@example.test', '$2y$10$IprhGOX355TN2Vz8Pvr4XOXcae27I8ov3SgxSRkGBDQ2leRvmKiBS', 'Big fan of practical advice and thoughtful discussions.', '2026-07-03 08:38:29');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Learning to fix things instead of replacing them', 'The zipper on my backpack broke last month. I watched a couple of tutorials and managed to get it working again instead of buying a new bag. The whole repair took fifteen minutes and felt far more satisfying than expected.', NULL, '2026-09-19 04:15:41');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 32: demo_oscarWaves
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_oscarWaves', 'demo_oscarwaves@example.test', '$2y$10$EHnrNc0wYd4xnwSpmavj/uLu2ffZRYcU9PyRIMvy3yyFbF4niSyea', 'Reading a little bit of everything, usually with a cup of coffee.', '2026-07-20 01:29:21');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Community radio is underrated', 'I stumbled on a local radio interview with people organizing a neighborhood cleanup. It was not a huge story but I learned something practical about the area. I''d like to find more small independent programs like that.', NULL, '2026-10-16 23:57:48');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 33: demo_sashaOnScreen
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_sashaOnScreen', 'demo_sashaonscreen@example.test', '$2y$10$XOR3v5rdNJGxTfG6ydIq5u5.RvJSRVpBbwL6SIXi2QRAjpzbIY4LS', 'Trying to spend less time refreshing headlines and more time reading.', '2026-07-02 04:25:36');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'The difference between a correction and a quiet edit', 'I saw a story change after it was published but could not tell which part had been updated. I appreciate sites that clearly explain corrections at the bottom rather than leaving readers to guess what happened.', NULL, '2026-11-07 15:55:37');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 34: demo_lowkeyDana
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_lowkeyDana', 'demo_lowkeydana@example.test', '$2y$10$iWFq2gFZQ1i3s1xH3e835eyEF1uI2tghjzIpe.gZOoOAPpZQWCyJS', 'Old games, strange puzzles and the occasional online match.', '2026-07-23 21:38:16');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Learning to enjoy fighting games without worrying about rank', 'I used to get frustrated every time I lost online. Recently I started practicing one situation at a time and treating matches as experiments. Losing is a lot less annoying when I can identify something I improved.', NULL, '2026-08-22 19:55:31');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 35: demo_coraWoods
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_coraWoods', 'demo_corawoods@example.test', '$2y$10$vICH0P1XG8WdVxA29YjwmOC/T.0BD.nAbQRBcuG7kLiAQAQIf4rIa', 'Movies, animation and the occasional late-night rewatch.', '2026-06-22 12:19:40');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'The hardest part of making a good short film', 'Some friends and I tried filming a five-minute story with a phone. We thought editing would be the challenge, but recording clear dialogue was far more frustrating. It gave me a new appreciation for movie sound crews.', NULL, '2026-08-08 11:42:40');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 36: demo_hugoFrames
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_hugoFrames', 'demo_hugoframes@example.test', '$2y$10$oAghrBbnenz.2IaIPFredefsUEF3sOdIg3NbNcr7UURcFvv78O6ci', 'Old games, strange puzzles and the occasional online match.', '2026-06-19 17:41:24');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'A small game jam idea about delivering packages', 'I''m sketching a prototype where you can only carry a couple of objects and need to plan routes through a small town. Nothing huge. The goal is to make the delivery decisions interesting before adding a story or elaborate graphics.', NULL, '2026-11-26 21:35:38');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 37: demo_indigoLee
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_indigoLee', 'demo_indigolee@example.test', '$2y$10$QpSk2eVrEfmgwrUUGRXSo.Q/t/uJSbSDXMwr.ncYemR2/eOi1/Ewy', NULL, '2026-07-12 09:54:35');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Do you keep your old electronics?', 'I still have a tiny MP3 player that works perfectly despite looking ancient. I don''t use it much, but throwing it away feels wasteful. Wondering how people decide which old devices are worth keeping.', NULL, '2026-10-08 09:56:37');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 38: demo_ivyQuinn
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_ivyQuinn', 'demo_ivyquinn@example.test', '$2y$10$1sPONEMZV.Cr1ScRogc32evj3b00/xmfJYs0EHYcGcTS/cfwwCxBa', 'Usually here to share little discoveries and pick up ideas from other people.', '2026-06-20 08:45:19');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Do handwritten notes help anyone else concentrate?', 'I type much faster than I write, but when I use a notebook I seem to remember the details better. During my last lecture I tried both approaches and the handwritten page was more useful afterward.', NULL, '2026-11-22 23:09:30');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'The appeal of replaying a short game', 'I don''t always want a hundred-hour adventure. Sometimes a tightly designed game that can be finished in a weekend is more enjoyable because I can replay it and notice all the clever little shortcuts.', NULL, '2026-11-20 18:10:17');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 39: demo_owenAfterHours
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_owenAfterHours', 'demo_owenafterhours@example.test', '$2y$10$yWqH0bo4vhAXB7EIaBJEuOQQ.ce38wJOg2vRb.oY1t/rNIfzZBq8m', 'Curious about game design, level layouts and interesting mechanics.', '2026-06-08 10:23:29');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'A good single-player game after a stressful week', 'I want something I can put down whenever I need a break and pick up without forgetting ten complicated systems. Short exploration games or gentle puzzles seem like a good fit. What is your go-to?', NULL, '2026-11-24 10:50:02');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 40: demo_minaPixel
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_minaPixel', 'demo_minapixel@example.test', '$2y$10$fNU90fTF8qzLA.86RcE0TuwDJ8akhcTc1Xd8PSym5ry8n6EK7XUy2', 'Here for movie discussions, soundtrack recommendations and hidden gems.', '2026-07-02 04:06:58');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Watching a film from a country I know little about', 'I made a list of international films after realizing how much of my watch history came from the same few countries. It has been a great way to discover storytelling choices that feel unfamiliar without treating a movie as a geography lesson.', NULL, '2026-11-15 14:32:59');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 41: demo_theoSideQuest
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_theoSideQuest', 'demo_theosidequest@example.test', '$2y$10$fqu4Ho.ICe/33LRP2b8U1O8rD/dYU/cHtLXcZSNYPNBrFlm8PnCTm', 'Movie night is usually my favorite part of the week.', '2026-07-22 05:53:27');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Why I started reading the credits', 'I used to close a movie as soon as the story ended. Now I sometimes stay for the names behind the sound design, sets and animation. It''s astonishing how many people contribute to moments that look effortless on screen.', NULL, '2026-11-09 03:55:45');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 42: demo_nickNotebook
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_nickNotebook', 'demo_nicknotebook@example.test', '$2y$10$6C6jL/nU846fVoxOdhOqh.YLfMbWuijCOZt23hN0J.LKPKbeI5vAu', 'Books, walks and small weekend adventures.', '2026-07-21 05:48:24');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Anyone practicing a second language with podcasts?', 'I can read articles fairly well but still lose track when people speak quickly. Listening to short interviews with transcripts has helped. Looking for ideas on how to stop translating every sentence in my head.', NULL, '2026-10-28 18:13:11');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'News archives are great for research projects', 'I found an old article while researching how my neighborhood changed over time. It answered questions that a recent overview barely mentioned. Reading sources written at different points in time makes the changes easier to see.', NULL, '2026-08-02 07:05:47');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 43: demo_lenaInTown
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_lenaInTown', 'demo_lenaintown@example.test', '$2y$10$Qm.cK9NVrmcvCtoRtXMW7OlDihFvg4rljMGhFOnIs4JO7OOA7ZkNS', 'Coffee, notebooks and whatever project I have forgotten to finish.', '2026-07-03 03:41:05');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'How do you decide when a project is finished?', 'I keep tweaking a small personal website even though it already does what I wanted. At some point the tweaks stop solving real problems. I wonder how other people decide that a project is good enough to share.', NULL, '2026-08-22 09:04:41');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 44: demo_avaSparks
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_avaSparks', 'demo_avasparks@example.test', '$2y$10$S2HOfMhp9w.tWAhP.wHNF.MW8Xh3PEGwq559CeRsqe.UJgxog/Thy', 'Mostly interested in single-player adventures and cooperative games.', '2026-07-04 11:14:07');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'A peaceful evening building a tiny village', 'I started a city builder intending to optimize everything and ended up spending an hour arranging paths and trees around a small park. It was far more relaxing than chasing the efficiency targets suggested by the game.', NULL, '2026-08-08 13:14:14');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 45: demo_benjiWest
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_benjiWest', 'demo_benjiwest@example.test', '$2y$10$5t7n56l9BbShTZSekqNz3.1c4.OQBFcPUUyudIw1KA0jUa/WhG/W6', 'Interested in local stories, public information and thoughtful reporting.', '2026-06-25 06:33:15');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'The value of including primary documents in an article', 'I appreciate it when a report links directly to the public notice, transcript or data behind its claims. Even if I don''t read the entire document, being able to check a specific detail makes the coverage easier to trust.', NULL, '2026-10-25 21:56:35');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 46: demo_jordanTape
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_jordanTape', 'demo_jordantape@example.test', '$2y$10$Z9BFoZnCX5m0g0dnKNra3uC0BVvgbgcpPUx0.jKMa0dQusJH8pFbK', NULL, '2026-07-22 03:38:02');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Reading a budget document without getting lost', 'I opened a public budget PDF and immediately got overwhelmed by its length. A plain-language summary helped me find the sections I cared about. Does anyone have tips for understanding the numbers without an accounting background?', NULL, '2026-08-22 21:09:54');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 47: demo_chrisReads
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_chrisReads', 'demo_chrisreads@example.test', '$2y$10$edNHdaUbIgycH33rf9WwSOXrUS2G.Pe0tCe6u8X9eQMCR41Ve7.gy', 'I like learning where a story came from and how it was reported.', '2026-07-12 03:17:20');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'How should news sites label opinion articles?', 'Sometimes I open an article expecting straight reporting and realize halfway through that I''m reading a column. A clear label near the headline would save a lot of confusion. Are there publications that do this particularly well?', NULL, '2026-10-12 04:12:23');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 48: demo_solAtSunset
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_solAtSunset', 'demo_solatsunset@example.test', '$2y$10$qAcLh5XszI1QW/sQZ2fqzu.ZAEwzM.t8JUjoNc3yY5o2pPa35jmJy', 'Curious about cities, public services and the stories behind the numbers.', '2026-07-10 04:11:21');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Do you still read a daily newspaper?', 'My grandfather used to read the paper from front to back. I mostly jump between headlines now, which means I miss topics outside my interests. Thinking about trying a daily digest to build a more balanced habit.', NULL, '2026-08-23 00:00:42');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 49: demo_kiraMoon
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_kiraMoon', 'demo_kiramoon@example.test', '$2y$10$MgNR5dgkrMWbpUPqUe0GkOhdxg3F1T1gNeCkUL6NBR32utFC4w2qy', 'Curious about cities, public services and the stories behind the numbers.', '2026-06-06 18:44:12');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Following city council meetings is easier than I expected', 'I tried watching a recording of a public meeting while making dinner. Some parts were dry, but it was interesting hearing how questions about ordinary neighborhood problems were discussed. Has anyone else tried following local government this way?', NULL, '2026-10-07 11:25:58');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 50: demo_ariCorner
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_ariCorner', 'demo_aricorner@example.test', '$2y$10$FXcTJnnefHta6peBOCugi.PKZSeslXOJ5/XMHRTZF0vNpFQBa52Eu', 'Enjoying games at my own pace, one weekend at a time.', '2026-06-28 15:10:30');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'The satisfaction of a carefully designed shortcut', 'In a dungeon I had spent ages exploring, I opened a door and found myself back near the entrance. Suddenly the whole layout made sense. I love levels that reward you by showing how their spaces connect.', NULL, '2026-08-22 01:21:10');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 51: demo_jasperKey
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_jasperKey', 'demo_jasperkey@example.test', '$2y$10$C6zc4MaNtNqKnqa8DJz9I.UiYGHCVxiOVb1hSPsD6FssKM6PDj5yu', 'Books, walks and small weekend adventures.', '2026-07-01 02:44:27');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'I started keeping a list of tiny wins', 'Instead of writing a detailed journal, I note one thing that went well each day. Some entries are ridiculous, like remembering to bring an umbrella, but seeing a week of them is unexpectedly encouraging.', NULL, '2026-11-12 06:35:30');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 52: demo_joOnPaper
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_joOnPaper', 'demo_joonpaper@example.test', '$2y$10$dRF578liLO2xP6ueRBhNL..GCO5KFw6.HqFJKqW2016xVbWV0sy6O', 'Movie night is usually my favorite part of the week.', '2026-06-11 17:14:02');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'What happened to practical miniature sets?', 'I watched a behind-the-scenes feature about constructing a miniature city and was impressed by the amount of detail. There is something compelling about photographed physical objects even when the effect is visibly imperfect.', NULL, '2026-08-08 15:31:44');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 53: demo_ninaRain
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_ninaRain', 'demo_ninarain@example.test', '$2y$10$.1HF4ovMr8zrMvz.FdhTx.Ocdya.eNGZkXGO6MCorwT6nzYptXVF.', 'Drawn to character-driven stories and interesting cinematography.', '2026-07-26 04:13:09');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Are remakes more interesting when they reinterpret the original?', 'I understand the appeal of a faithful remake, but I find it more exciting when a filmmaker has a new interpretation rather than reproducing every familiar moment. Ideally both versions have a reason to exist.', NULL, '2026-10-09 04:47:45');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Why accessibility matters in online journalism', 'I tried reading several articles on my phone with text enlarged and some menus completely covered the page. It made me think about how often important public information is hard to access for reasons that have nothing to do with the writing.', NULL, '2026-09-09 13:33:55');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 54: demo_maxTransit
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_maxTransit', 'demo_maxtransit@example.test', '$2y$10$NCECJNBtzJQPX1Uz1nM7AuBUXc7SvetGffhjAMH6sKRvm8713cMBS', 'Always looking for good articles and perspectives I missed.', '2026-07-20 23:02:46');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Are push alerts getting less useful?', 'I turned off alerts from a few apps after getting interrupted by stories I would not consider urgent. I still want genuine emergency notifications, but not every update to a story that can wait until lunch.', NULL, '2026-08-07 06:39:49');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 55: demo_brooklynPine
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_brooklynPine', 'demo_brooklynpine@example.test', '$2y$10$0u3.oCTs77faotwqBPB7a.kAatbRhL4dqqKtbEQAN4ZkSj3IBgkUO', NULL, '2026-07-19 11:19:27');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Do you save articles for later and actually read them?', 'I have a huge list of bookmarked investigations and interviews that I never get through. Recently I started saving only three at a time and deleting one after I read it. It''s been more manageable than an endless archive.', NULL, '2026-09-21 12:15:59');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 56: demo_finchStudio
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_finchStudio', 'demo_finchstudio@example.test', '$2y$10$LDFgpmGXn/VhssHHGqCPBOocWm0MNn6zeXWrQ/2pdcVZ0dz0j1H8i', 'Curious about cities, public services and the stories behind the numbers.', '2026-07-23 13:55:53');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Why I check the publication date before sharing articles', 'A relative forwarded an alarming headline yesterday and it turned out to be several years old. It wasn''t fake, just missing context. Now I check the timestamp and original source before passing anything along.', NULL, '2026-10-31 14:46:28');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Favorite games with satisfying inventory management', 'I know it sounds strange, but arranging gear into a limited inventory is almost a puzzle for me. It forces you to make interesting decisions about what to carry rather than collecting everything in sight.', NULL, '2026-11-21 19:39:12');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 57: demo_robinRambles
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_robinRambles', 'demo_robinrambles@example.test', '$2y$10$e454QeSuI4P2260mSDmkMeCMwz9p4NUJ0vvECtTfPJs2MkS58q7h2', 'Enjoying games at my own pace, one weekend at a time.', '2026-07-10 14:55:12');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Does frame rate matter more than visual quality for you?', 'I reduced some graphics settings in a game to make movement smoother and found I enjoyed it much more. The lower-resolution textures stopped bothering me after a few minutes, while uneven movement was always distracting.', NULL, '2026-09-19 19:36:06');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 58: demo_mossyDesk
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_mossyDesk', 'demo_mossydesk@example.test', '$2y$10$nLFXsrgmqcNhzzDF.pM2P.VuP.hLkSKExqJR.XMKIKqhe.TkxvwOO', 'Making things, fixing things, and occasionally breaking things.', '2026-06-13 06:33:42');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'What makes a forum feel welcoming?', 'I like communities where a very basic question gets an actual answer instead of a sarcastic reply. Clear thread titles and a friendly moderator also make a big difference. What convinced you to stick around on a forum?', NULL, '2026-11-18 15:36:27');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 59: demo_ezraDrafts
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_ezraDrafts', 'demo_ezradrafts@example.test', '$2y$10$3cPqXknPwWGNdAa5GSscCORdTeLhkP3//8/NFJK08IpYaITRsUQ8S', 'My favorite games tend to have a great sense of atmosphere.', '2026-07-29 07:12:16');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'A small appreciation for good controller layouts', 'I tried two games back to back and was surprised how much more comfortable one felt despite both using the same buttons. Having frequently used actions close to the thumb makes a difference during longer sessions.', NULL, '2026-10-07 05:11:17');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 60: demo_beeAtNoon
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_beeAtNoon', 'demo_beeatnoon@example.test', '$2y$10$Ky8ZNjAL2ymf4SmpbzkTPuuPuiOfTZosri0cf/Ie0NbWi5BnZDd2G', 'Interested in local stories, public information and thoughtful reporting.', '2026-06-16 09:02:23');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Reporting on technology without the marketing language', 'A product announcement often reads like a press release with slightly different punctuation. I''d rather see what a tool actually does, who can use it and what tradeoffs it introduces. Are there writers you trust for that style?', NULL, '2026-09-29 17:58:18');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 61: demo_kenjiArcade
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_kenjiArcade', 'demo_kenjiarcade@example.test', '$2y$10$LCPkZJa29D3vz/KE0zBobukH8mD17l28ckXRDJqQpShfyTxhvWQAu', 'Interested in media literacy and respectful discussion.', '2026-06-26 12:09:27');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Local library newsletters deserve more attention', 'I subscribed to my borough''s library newsletter and found out about a free workshop I would never have seen on social media. Local institutions seem to publish useful updates that rarely make it into regular news feeds.', NULL, '2026-09-27 18:17:04');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 62: demo_marinShelf
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_marinShelf', 'demo_marinshelf@example.test', '$2y$10$BskiWRhWMm8YVVeMwCwFZuTaTGCp600cTGgc3XhAa0O84o7ggSO2e', 'A little curious about everything. Especially interested in everyday things that make life easier.', '2026-07-02 09:07:29');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Getting comfortable with doing things alone', 'I went to a museum by myself for the first time and stayed much longer in the rooms that interested me. No rushing and no negotiating the itinerary. It felt awkward at first but I''d happily do it again.', NULL, '2026-08-21 21:02:55');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 63: demo_daniFilm
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_daniFilm', 'demo_danifilm@example.test', '$2y$10$18LGrA4oKbSvtRQqsQq6eO3peF7zd2mAbbY9NQwRI5VtPvHLg1Gtm', 'My favorite games tend to have a great sense of atmosphere.', '2026-06-26 15:28:23');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'A strategy game that helped me appreciate resource tradeoffs', 'I used to build every upgrade immediately until a match taught me how quickly that can leave you without resources for something urgent. Delaying an upgrade at the right moment is a strategy skill I never expected to enjoy.', NULL, '2026-10-04 15:47:19');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'The joys of taking a walk without headphones', 'I forgot my earbuds this morning and noticed a little bakery on my usual route that I''ve passed dozens of times. Sometimes constantly having something playing makes the neighborhood disappear. Going to try leaving them home more often.', NULL, '2026-08-06 08:41:59');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 64: demo_rowanTrail
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_rowanTrail', 'demo_rowantrail@example.test', '$2y$10$IYCXAVRdIJqvdyz4edcxV.MFEll48vHOI6ajf4iNqtOlOqugFsZz2', NULL, '2026-06-12 07:38:16');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Does watching with subtitles change the experience?', 'I usually keep subtitles on even when I understand the language. Sometimes it helps with quiet dialogue, but occasionally I catch myself reading instead of noticing an actor''s expression. Curious about people''s preferences.', NULL, '2026-10-23 14:35:41');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 65: demo_remyQuiet
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_remyQuiet', 'demo_remyquiet@example.test', '$2y$10$romHndm6mPZ6BueZDUORUuXp9rnhDB1HvfbIK.64LzJsRO2plYQiO', 'Usually here to share little discoveries and pick up ideas from other people.', '2026-07-07 12:24:54');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Is anyone else a terrible plant parent?', 'My basil survived the entire summer and then died the week I started paying attention to it. I suspect I overwatered it. Looking for a desk plant that can tolerate an occasionally forgetful owner.', NULL, '2026-09-27 02:16:57');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 66: demo_skyePlays
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_skyePlays', 'demo_skyeplays@example.test', '$2y$10$Nl8qeL6ROILq6Z7xpoNT4.wAa4pOTTA2OByJiFe/CyzNUFasSDlYa', 'Movie night is usually my favorite part of the week.', '2026-07-27 20:21:49');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Films where the city feels like another character', 'I enjoy stories that could not easily be transplanted to another location. The lighting, architecture and sounds of the streets make the setting feel essential rather than decorative. Any favorites along those lines?', NULL, '2026-10-01 16:53:44');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 67: demo_basilAndBrew
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_basilAndBrew', 'demo_basilandbrew@example.test', '$2y$10$C2qN1hG3SExyX4ezfUOkF.7pARPK5iVZA9FmeVYv99yzoEudMYW/O', 'Here for good conversations, odd questions and the occasional recommendation.', '2026-06-14 05:13:08');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'The best thing about keeping a small balcony garden', 'The tomatoes were a disaster, but the mint grew so enthusiastically that I started giving it away. It has been nice having a tiny routine in the morning before opening my laptop.', NULL, '2026-08-06 08:39:38');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 68: demo_piperLines
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_piperLines', 'demo_piperlines@example.test', '$2y$10$e9Z/ZMiol..nPH3.XTn31OPx8ESv9FpwtSjZuVTMG9iso8whzOXoC', 'Curious about cities, public services and the stories behind the numbers.', '2026-06-30 00:15:26');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'What makes a good science news article?', 'I appreciate reporters who link to the original study and explain its limitations rather than announce a miracle breakthrough. It is frustrating when a careful result becomes an exaggerated headline by the time it reaches my feed.', NULL, '2026-11-18 16:26:26');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 69: demo_loganEcho
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_loganEcho', 'demo_loganecho@example.test', '$2y$10$pK.KoHuutCRd.R19G5WXi.bqYIQIivEWqDERg/v0a6l6Y.BZLzCQy', 'Following community updates and technology news when I have the time.', '2026-06-10 07:43:12');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'What local updates would you like to see covered more often?', 'I would love more reporting on library hours, neighborhood construction, park maintenance and community classes. These are small things but they genuinely affect everyday life more than many national headlines.', NULL, '2026-10-06 17:27:01');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Neighborhood flyers as a source of local stories', 'There''s a community noticeboard at the grocery store that has more useful information about my immediate area than my recommended news feed. It feels like a good complement to online reporting, especially for small events.', NULL, '2026-11-13 01:08:39');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 70: demo_adeleOnAir
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_adeleOnAir', 'demo_adeleonair@example.test', '$2y$10$DziXLASZ6v9q9M60Y7zmfeA/HTfx73rALglQqVLoO1C6ThYXm0u1u', 'Movie night is usually my favorite part of the week.', '2026-07-08 09:33:01');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Perfect Blue and the feeling of losing your bearings', 'I revisited Perfect Blue and was struck by how seamlessly it shifts between performance, memory and reality. Even knowing the ending didn''t make the middle sections less unsettling. Still one of my favorite examples of psychological animation.', NULL, '2026-08-03 09:28:24');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 71: demo_samiraLoop
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_samiraLoop', 'demo_samiraloop@example.test', '$2y$10$noEcQzyDcyQkDbaTPkPNM.6t.yebPtBENdeNTLWPOMs75i8A2BaCW', 'Usually here to share little discoveries and pick up ideas from other people.', '2026-07-17 20:52:09');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Recommendations for quiet places to work', 'The coffee shop near me has started playing music louder than I can handle while studying. Home is not much better because I get distracted. Public libraries have been my best discovery lately. Where do you go when you need to focus?', NULL, '2026-08-17 17:28:20');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 72: demo_dylanPress
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_dylanPress', 'demo_dylanpress@example.test', '$2y$10$AKYoNmglYFut/w7./6EYOeFR9WpXAe8nLdau59Pp1IXF1/2CJDIIy', 'Usually exploring every side path before getting back to the main quest.', '2026-06-26 19:03:50');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'I finally understand why people love slower puzzle games', 'I spent an evening playing a game where progress depended on taking notes rather than reacting quickly. Solving the last room felt more rewarding than beating a difficult boss. Looking for other puzzles with that same feeling.', NULL, '2026-08-11 10:58:52');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 73: demo_taliaCedar
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_taliaCedar', 'demo_taliacedar@example.test', '$2y$10$0jShJglvPfYupqgZSkKW9e362nf42vkwBv3botG/IfPthmCKebCcG', NULL, '2026-07-18 05:07:46');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Why do some movie endings stay with you for days?', 'I watched a short drama last night that ended with a simple conversation and no huge reveal. Somehow I kept reconsidering the final scene all morning. I think ambiguity works best when the characters feel believable.', NULL, '2026-09-15 11:06:33');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 74: demo_alexQuarter
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_alexQuarter', 'demo_alexquarter@example.test', '$2y$10$XbCP8xK72brRcZf6/2cOdOYX2tHsGOzSuSW1fymLhvrNJzy5bjGHe', 'Collecting film recommendations faster than I can watch them.', '2026-06-27 05:29:25');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'A surprisingly enjoyable low-budget sci-fi movie night', 'A friend suggested Primer and warned me not to expect to understand everything immediately. We ended up pausing afterward to sketch a timeline on paper. It was the most engaged I''ve been with a movie in ages.', NULL, '2026-09-25 00:00:41');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 75: demo_samQuest
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_samQuest', 'demo_samquest@example.test', '$2y$10$Q8o3Yzg9MCziz9TX6.6hy.u9E0NYOwAOsH3IvV.IhY.xmJWAzevtW', 'Usually here to share little discoveries and pick up ideas from other people.', '2026-07-12 03:34:20');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Anyone else prefer physical buttons on appliances?', 'My friend''s microwave has three confusing menus on its touch panel. Mine has two knobs and I can use it half asleep. Sometimes the older interface is just better. Are there other devices where you prefer the simple version?', NULL, '2026-08-25 14:55:58');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 76: demo_irisFlicker
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_irisFlicker', 'demo_irisflicker@example.test', '$2y$10$Y96eGA30dM.G4ppFSXRflu21rZJtNatpC91IF/LSnqjdEyKyNSPdK', 'Old games, strange puzzles and the occasional online match.', '2026-07-03 14:07:46');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Rediscovering a racing game with friends', 'A few of us picked up an old kart racer for a casual evening. Nobody remembered the shortcuts and we spent half the races laughing at our terrible driving. Sometimes familiar games are more fun when everyone starts rusty.', NULL, '2026-11-15 15:36:43');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 77: demo_lucasPocket
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_lucasPocket', 'demo_lucaspocket@example.test', '$2y$10$jnEzsJQxsl8CVtHKpvgflOSCYloE.S6n8TgQGfQY3MhVHji92rpMC', 'Trying to spend less time refreshing headlines and more time reading.', '2026-06-26 05:41:11');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Is a weekly news habit enough for staying informed?', 'I''ve replaced constant alerts with a couple of planned reading sessions. I feel less overwhelmed, although I sometimes wonder what I''m missing. Interested in how other people balance being informed with avoiding nonstop updates.', NULL, '2026-09-20 01:52:16');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 78: demo_elenaPages
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_elenaPages', 'demo_elenapages@example.test', '$2y$10$/W.l7WBso.XYkz0Y9MJhHOXe6AQNWZWS1eqmSI5nC.L0ygkzgH3q2', 'Always looking for good articles and perspectives I missed.', '2026-07-25 05:23:48');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'News about public transit should include the alternatives', 'Whenever I read about service disruptions, I immediately look for what riders can do instead. A story that includes accessible alternatives is much more useful than one that only repeats the announcement.', NULL, '2026-09-17 01:25:37');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 79: demo_reeveController
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_reeveController', 'demo_reevecontroller@example.test', '$2y$10$lDeUa/dAVsHbm/gXaqVI4.OooZ1KKqKhg21EeZIdUmHOGOwdQdfl.', 'My favorite games tend to have a great sense of atmosphere.', '2026-06-23 14:00:43');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Do you try unusual builds on a second playthrough?', 'I tend to choose a safe, balanced character the first time and experiment on the second. Playing with a weird set of limitations can make familiar encounters feel new. Recently I found out a tool I''d ignored was actually incredibly useful.', NULL, '2026-11-04 04:49:54');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 80: demo_morganBeats
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_morganBeats', 'demo_morganbeats@example.test', '$2y$10$sCzALg5n/07EZpVU3I3djeUpd.DjFY1VBinTJ2gcHO1GNqTrdnj9C', 'Here for game recommendations and friendly discussions.', '2026-07-08 03:45:10');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'What makes a boss fight memorable without being unfair?', 'My favorite bosses teach their patterns through readable animations and still surprise me with small changes later. I get less enjoyment from battles where I cannot tell what I should have done differently.', NULL, '2026-10-26 15:20:15');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'How much does the opening scene matter to you?', 'A movie can win me over immediately if it establishes a strong mood, even without much exposition. I like openings that make me curious about what kind of world I have entered rather than dumping the entire backstory.', NULL, '2026-08-03 10:03:07');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 81: demo_kianNotebook
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_kianNotebook', 'demo_kiannotebook@example.test', '$2y$10$HITg/r7WLXccIw.6JIxxSOejjZFERD6iXYiod/PVuMSLI05Gyp7va', 'Playing games, tinkering with settings and adding things to my backlog.', '2026-07-06 17:16:29');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'What makes a great cooperative game?', 'My friends and I enjoy games where everyone has a useful role without needing to memorize complicated builds. Some of our best moments happened when a poorly planned rescue somehow worked at the last second.', NULL, '2026-08-19 18:34:58');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 82: demo_junoFrame
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_junoFrame', 'demo_junoframe@example.test', '$2y$10$5YC4nbO9sd9zpbsQGAqiveZ3XHJMDa3zbx6oMm3zgiW4Pxc95G24e', NULL, '2026-07-23 16:41:05');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'A surprisingly good experience at the repair cafe', 'Someone helped me diagnose a lamp that kept flickering instead of simply telling me to buy another. We fixed a loose connection and it works again. I wish more neighborhoods had places where people could learn these skills.', NULL, '2026-10-01 11:49:10');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 83: demo_averyTide
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_averyTide', 'demo_averytide@example.test', '$2y$10$RUSW2gXxXF7ABgxt5nCC5eU3raY8gCmEL62ovYVLhbxx3l7PYUQEG', 'Movie night is usually my favorite part of the week.', '2026-06-07 20:02:50');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'The soundtrack sometimes becomes the whole memory of a film', 'I heard part of an instrumental score yesterday and immediately remembered a scene I''d forgotten. Film music seems especially powerful when it is tied to a specific visual or feeling rather than constantly telling us what to feel.', NULL, '2026-08-17 10:13:30');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 84: demo_reeceReads
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_reeceReads', 'demo_reecereads@example.test', '$2y$10$Uyr3M.zXZeylbWqgJOhZneUep49R8uEAEpDyqoMzBjLKTCqIZ6bN2', 'A little curious about everything. Especially interested in everyday things that make life easier.', '2026-06-04 17:20:08');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Anyone collecting something unusual?', 'I have been saving the transit cards from cities I visit. They fit in a small box and each one reminds me of a particular trip. Curious whether anyone here has a collection that started completely by accident.', NULL, '2026-10-11 16:38:04');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 85: demo_siennaStudio
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_siennaStudio', 'demo_siennastudio@example.test', '$2y$10$s./pQNtdKhhQEWDwvSgojegwr9WZv5Ih9W0il0i1q8jjix663765O', 'Reading a little bit of everything, usually with a cup of coffee.', '2026-06-27 20:25:45');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Finding the original interview behind a viral quote', 'A short quote circulated without the preceding question, and the full interview gave it a different meaning. Whenever possible I now look for the original transcript rather than trusting a screenshot of a sentence.', NULL, '2026-11-23 02:38:50');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 86: demo_cadeAnalog
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_cadeAnalog', 'demo_cadeanalog@example.test', '$2y$10$QjCqIIiOMGaNMOHLjrLZXOFEkfMdjqB7D9xgRGQYeNGc93ZgiyhT2', 'Playing games, tinkering with settings and adding things to my backlog.', '2026-06-16 07:59:17');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'How do you decide which games to finish?', 'My backlog has become a collection of games that I restart and abandon after a few hours. I''m trying to finish one short game before buying anything else instead of treating completion like an obligation.', NULL, '2026-08-29 06:48:18');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 87: demo_mattOnTrack
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_mattOnTrack', 'demo_mattontrack@example.test', '$2y$10$fUGcxyekEE2zfIa/nx0t/e3o1LqhLdse4s9cnHcJQNHQZZDFt0INS', 'A little curious about everything. Especially interested in everyday things that make life easier.', '2026-06-02 18:04:36');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'What is your favorite way to discover new music?', 'I have been listening to the same playlist for months. A friend sent me three albums last week and it reminded me how much good stuff I never hear through recommendations. Do you follow radio shows, record stores, or other listeners?', NULL, '2026-09-23 05:50:58');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 88: demo_neveRambles
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_neveRambles', 'demo_neverambles@example.test', '$2y$10$T8KYTJ38grMiIPeTW0ohvuirJpyGjkgUDVd1YV.pFBW9Ape6W/hu2', 'Here for movie discussions, soundtrack recommendations and hidden gems.', '2026-07-02 14:27:33');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Checking out older silent films for the first time', 'I expected the absence of dialogue to make them difficult to follow, but the visuals were much more expressive than I imagined. The Cabinet of Dr. Caligari was a particularly interesting introduction to how sets can shape the mood.', NULL, '2026-11-06 05:58:24');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'When a game''s tutorial feels like part of the story', 'I appreciate games that introduce a mechanic naturally instead of pausing every minute with an instruction overlay. Learning through a small safe challenge makes me remember the controls much better than reading a list.', NULL, '2026-11-01 17:50:37');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 89: demo_frankieLoom
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_frankieLoom', 'demo_frankieloom@example.test', '$2y$10$v/BnAwXN/l2J9SZuKBuMFu7apRb7UMxxcUtdldlQgnzb7LyQZsDRu', 'Here for movie discussions, soundtrack recommendations and hidden gems.', '2026-06-19 09:49:26');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Movie theaters versus watching at home', 'I love the big screen but sometimes prefer home for quiet dialogue-heavy films. There is no wrong setup as long as the film has your attention, although the atmosphere of a good theater is hard to replace.', NULL, '2026-10-24 04:52:38');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 90: demo_aliaLens
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_aliaLens', 'demo_alialens@example.test', '$2y$10$HHVPUWat1UHexkA6PhdWh.lRGkLEcQw/UR3QCI82GfHzjvboQqEFe', 'Sometimes I watch a movie twice just to catch the small details.', '2026-06-11 03:18:56');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Documentaries about everyday crafts', 'I recently watched a documentary following a furniture maker''s daily routine. There was no huge plot twist, just a surprisingly absorbing look at someone doing something well. I''d like to find more films about ordinary skilled work.', NULL, '2026-09-25 00:50:09');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 91: demo_rubyNorth
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_rubyNorth', 'demo_rubynorth@example.test', '$2y$10$vnu/fblosAkn5KJI1706s.nGT6GvURQOtoKMVMPSsHGJg7rB4EbyG', NULL, '2026-07-02 20:51:22');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Learning how to read a weather advisory', 'I used to glance at the forecast and ignore the detailed notices. A recent rainstorm convinced me to look at the timing, affected area and advice rather than just the dramatic icon in my app.', NULL, '2026-11-09 02:54:39');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 92: demo_devNight
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_devNight', 'demo_devnight@example.test', '$2y$10$zPJ9QZA3l01BumvmUN.r/.jWTKF6BfQtGrnaiNFYIIG6C4F3gqnYu', 'Enjoying games at my own pace, one weekend at a time.', '2026-06-22 21:39:03');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Why are good sound cues so valuable in multiplayer games?', 'I noticed I react to footsteps and reload sounds long before I consciously see an opponent. Games with clear directional audio make certain situations easier to understand without adding extra interface elements.', NULL, '2026-11-24 12:06:25');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 93: demo_quinPencil
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_quinPencil', 'demo_quinpencil@example.test', '$2y$10$oEVT0e6ZULQoNP8PRPODg.BPuzvNuhhE7aC3dN5pBHtsq3OLI9T6O', 'Learning new hobbies slowly and enjoying the process.', '2026-07-06 10:40:27');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'A hobby you wish you had started earlier', 'I borrowed a cheap sketchbook from a friend and spent an evening drawing the view outside my window. Everything looked slightly crooked and I loved doing it anyway. What hobby surprised you after you finally gave it a chance?', NULL, '2026-08-16 01:19:35');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 94: demo_sorenBuilds
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_sorenBuilds', 'demo_sorenbuilds@example.test', '$2y$10$fCl8jgOmGRxOegRYb3wcx.3Y8gvHfLjf08OClcd2hUAjVZnzO10e.', 'Movie night is usually my favorite part of the week.', '2026-07-22 16:15:39');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'Favorite films that take place almost entirely in one room?', 'I love how a limited setting forces the movie to depend on characters and dialogue. 12 Angry Men is the obvious example for me, but I''d enjoy discovering less famous films that use a similarly simple setup.', NULL, '2026-09-26 01:20:52');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 95: demo_larkMedia
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_larkMedia', 'demo_larkmedia@example.test', '$2y$10$2qBugiIb6qs0MUj32AqfZORQ.YIXBoB4yB7hbNdIOT1H3WjcEfGeC', 'Interested in media literacy and respectful discussion.', '2026-06-03 13:47:41');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'What do you look for in election coverage?', 'I try to read explanations of how voting works, what offices are responsible for and what candidates have actually proposed. Coverage focused only on who''s winning the latest poll doesn''t help me understand much.', NULL, '2026-08-21 12:52:39');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 96: demo_kaiInMotion
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_kaiInMotion', 'demo_kaiinmotion@example.test', '$2y$10$K9yF4ltcZ0tM9ujhZjpY3.tSOUGHQj.Beky0TnDZWaTzyzNK/qPku', 'Making things, fixing things, and occasionally breaking things.', '2026-06-18 00:21:37');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'Trying to get back into reading after a long break', 'I keep starting books, reading forty pages and forgetting about them for weeks. This time I''m trying short stories instead. Does anyone have a collection they actually finished and enjoyed?', NULL, '2026-10-13 13:24:23');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 97: demo_mikaOrbit
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_mikaOrbit', 'demo_mikaorbit@example.test', '$2y$10$WN1uU337p8LBbaeX1Q3LSeE.fYeSxcI5pkvb4vb7iUNGxCpmay/Aa', 'Trying to spend less time refreshing headlines and more time reading.', '2026-07-06 02:00:31');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (2, @seed_user_id, 'Maps can make local reporting much clearer', 'A story about road closures made very little sense until I found a map of the affected streets. A small visual can do more than three paragraphs when the story is about geography. I wish that were more common.', NULL, '2026-10-18 12:20:36');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'What is the most useful thing you learned outside school?', 'For me it was basic cooking. Nobody warned me how much money and time you can save once you understand how to make a few flexible meals rather than follow a recipe exactly.', NULL, '2026-09-24 18:40:10');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 98: demo_emeryPages
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_emeryPages', 'demo_emerypages@example.test', '$2y$10$I.tmjuYocPx6xXCKH8z3/ONHgwhA8V0jqyuvUp9fojtiCPIbhvX2K', 'Mostly interested in single-player adventures and cooperative games.', '2026-06-16 23:38:30');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Why I love games that don''t explain every piece of lore', 'Finding a letter in an abandoned building or noticing two characters tell different versions of an event makes the world feel deeper. I like gathering clues rather than getting a huge encyclopedia entry at the beginning.', NULL, '2026-11-08 18:40:23');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 99: demo_tobyTrail
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_tobyTrail', 'demo_tobytrail@example.test', '$2y$10$TBZ1yLLc4nyDQ0eQ.2iIVuIL8bVEGbWFw0mXWIf5FIXcQoWMS9CUm', 'Mostly interested in single-player adventures and cooperative games.', '2026-06-12 13:26:53');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (4, @seed_user_id, 'Is it worth playing the original before a remake?', 'I''m curious about how older game mechanics compare with modernized versions. Sometimes the quirks of the original are part of its identity. I''m tempted to play both rather than assume the newer version automatically improves everything.', NULL, '2026-09-16 20:25:47');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (3, @seed_user_id, 'A movie night with a one-decade theme', 'Our group picked the 1970s for our next movie night and everyone is bringing a suggestion from a different genre. I''m hoping we''ll find something unexpected instead of choosing only the obvious classics.', NULL, '2026-10-10 22:40:44');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

-- Demo user 100: demo_sageSpare
INSERT INTO users (username, email, password, bio, created_at) VALUES ('demo_sageSpare', 'demo_sagespare@example.test', '$2y$10$.f6SiF7v1yxtBI/zlFGxaejVRc7cCKEnejN4iTWr22qO3gbDL8mpK', NULL, '2026-06-08 08:15:47');
SET @seed_user_id = LAST_INSERT_ID();
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'A budget-friendly weekend idea', 'A few friends and I did a picnic where everyone brought one dish and one board game. It cost almost nothing and ended up being more fun than our usual expensive plans. Sharing in case anyone needs an idea for the weekend.', NULL, '2026-10-18 16:34:21');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;
INSERT INTO threads (section_id, user_id, title, content, reference_url, created_at)
VALUES (1, @seed_user_id, 'What do you do when you have an unexpected free afternoon?', 'My Saturday plans fell through and I ended up walking around a neighborhood I barely know. It was more refreshing than scrolling at home. Anyone have a favorite low-effort way to spend a few spare hours?', NULL, '2026-10-02 22:01:11');
SET @seed_thread_id = LAST_INSERT_ID();
UPDATE threads SET title = CONCAT(@seed_thread_id, ' | ', @seed_user_id, ' | ', title)
WHERE id = @seed_thread_id;

COMMIT;
