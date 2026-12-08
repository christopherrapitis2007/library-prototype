
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `author` varchar(150) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `publication_year` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_date` datetime DEFAULT current_timestamp(),
  `status` enum('active','completed','cancelled') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `roles` (`id`, `name`) VALUES
(2, 'Βιβλιοθηκονόμος'),
(1, 'Μέλος');





CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Άδειασμα δεδομένων του πίνακα `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `role_id`, `created_at`) VALUES
(3, 'chris', 'chris@gmail.com', '$2y$10$mbqgdvBBWRfO4JwNdP48a.bDSeUVQCLnmjBvwzc2VNo7JIjm9D5yq', 1, '2026-11-23 16:58:42'),
(5, 'chris@gmail.com', 'korinafrangou@gmail.com', '$2y$10$nxntfJ0SjTe6oQcdVFIfN.sBG6LDDP7Yi5OUBRlfGFGHnji3myHg2', 1, '2026-11-23 17:05:11'),
(6, 'chri', 'christopherrapitis2007@gmail.com', '$2y$10$/vkyN9th5BNVeYnMDELOPuTO1KxedNV1P86jTC8CJRcxP8MOCKYkq', 1, '2026-11-23 17:06:21'),
(7, 'Chrisrpts', 'test@gmail.com', '$2y$10$Ve7OTIKE6f0bCr1Wifyv0e.KajFCN1rkDdCWvuTGtdxJ22/VoYF7u', 1, '2026-11-23 17:11:07'),
(8, 'test2007', 'test2007@gmail.com', '$2y$10$0nR3qtRHnBESsj4GuezMweYzDh/IfzmtWCRATLE2ybxIv.dTfXRpO', 1, '2026-11-23 17:52:49'),
(9, 'christophere', 'thimiolas@gmail.com', '$2y$10$ipY953wcUwM4RrXsVfY3KeDmgR2sqMRHFsMBS3jnXgjmpBKa5ax7S', 1, '2026-12-07 19:13:03'),
(10, 'foths', 'fotaras@gmail.com', '$2y$10$lg9o7eoeiA/GCQHiQQWOT.uy0NG7wQ/is/BnmgrphQCq0F6/A2aC6', 2, '2026-12-08 14:45:32'),
(11, 'test2', 'test2@gmail.com', '$2y$10$RBlskily7l/KSBYZrDSuYukReNXmQkK9dRP79U4em1lClxR.ltBzS', 1, '2026-12-08 14:49:25');


ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);


ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);


ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);


ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;


ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;


ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);



ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);



ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
