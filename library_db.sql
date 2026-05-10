-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Май 10 2026 г., 15:52
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `library_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `publish_year` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `description`, `image`, `genre`, `publish_year`, `created_at`) VALUES
(1, 'Wiedźmin: Ostatnie życzenie', 'Andrzej Sapkowski', 'Zbiór opowiadań wprowadzających w mroczny, brutalny i fascynujący świat wiedźmina Geralta z Rivii. Geralt to zmutowany łowca potworów, który za pieniądze chroni ludzi przed bestiami. Często jednak okazuje się, że prawdziwymi potworami są sami ludzie. Książka to genialne reinterpretacje znanych baśni, pełne cynicznego humoru, trudnych wyborów moralnych i motywu \"mniejszego zła\".', '1778419920_wiedzmin.jpeg', 'Fantasy', 1993, '2026-05-10 15:12:17'),
(2, 'Solaris', 'Stanisław Lem', 'Klasyka światowego science fiction autorstwa Stanisława Lema. Na stację badawczą unoszącą się nad pokrytą plazmatycznym oceanem planetą Solaris przybywa psycholog Kris Kelvin. Odkrywa, że ocean jest inteligentną formą życia, która w niezrozumiały sposób materializuje najbardziej ukryte, bolesne wspomnienia i lęki członków załogi. To głęboka refleksja nad granicami ludzkiego poznania.', '1778420734_solaris.jpg', 'Sci-Fi', 1961, '2026-05-10 15:12:17'),
(3, 'Lalka', 'Bolesław Prus', 'Jedna z najwybitniejszych polskich powieści. Ukazuje szeroką panoramę XIX-wiecznej Warszawy i konflikt między odchodzącym w przeszłość romantyzmem a narastającym pozytywizmem. Główny bohater, bogaty kupiec Stanisław Wokulski, zakochuje się bez pamięci w arystokratce Izabeli Łęckiej. Jego tragiczna miłość obnaża pustkę i hipokryzję ówczesnych wyższych sfer.', '1778420771_lallka.jpg', 'Powieść', 1890, '2026-05-10 15:12:17'),
(4, 'Pan Tadeusz', 'Adam Mickiewicz', 'Polska epopeja narodowa napisana przez Adama Mickiewicza na emigracji w Paryżu. Akcja toczy się na Litwie w latach 1811-1812. Utwór w mistrzowski sposób ukazuje życie szlachty polskiej u progu wojen napoleońskich. Osią fabuły jest spór o zamek między rodami Horeszków i Sopliców, przeplatany romansem Tadeusza i Zosi oraz historią tajemniczego księdza Robaka, który przygotowuje zbrojne powstanie przeciwko zaborcy.', '1778420805_panTadeusz.jpg', 'Poezja', 1834, '2026-05-10 15:12:17'),
(5, 'Hobbit, czyli tam i z powrotem', 'J.R.R. Tolkien', 'Klasyczna opowieść o wyprawie Bilbo Bagginsa, grupy trzynastu krasnoludów i czarodzieja Gandalfa w celu odzyskania zaginionego królestwa pod Samotną Górą oraz ukrytych tam skarbów. Po drodze Bilbo znajduje magiczny pierścień i spotyka tajemniczego Golluma. To opowieść o odwadze, przyjaźni i odkrywaniu w sobie bohatera, nawet jeśli jest się tylko małym hobbitem.', '1778420455_hobbit.jpg', 'Fantasy', 1937, '2026-05-10 15:30:08'),
(6, '1984', 'George Orwell', 'Jedna z najważniejszych powieści antyutopijnych w literaturze. Przedstawia przerażającą wizję totalitarnego państwa Oceania, w którym Wielki Brat śledzi każdy krok obywateli, a wolność myśli jest surowo karana jako \"myślozbrodnia\". Główny bohater, Winston Smith, pracuje w Ministerstwie Prawdy, gdzie zajmuje się fałszowaniem historii, jednak w głębi duszy zaczyna buntować się przeciwko systemowi.', '1778420488_1984.jpg', 'Sci-Fi', 1949, '2026-05-10 15:30:08'),
(7, 'Zbrodnia i kara', 'Fiodor Dostojewski', 'Genialne studium ludzkiej psychiki i moralności. Główny bohater, ubogi petersburski student Rodion Raskolnikow, w oparciu o własną teorię o \"ludziach niezwykłych\", postanawia zamordować i obrabować starą lichwiarkę. Powieść skupia się na jego wewnętrznych torturach, poczuciu winy, paranoi oraz powolnej drodze do odkupienia, w której pomaga mu głęboko wierząca Sonia.', '1778420523_punishment.jpg', 'Powieść psychologiczna', 1866, '2026-05-10 15:30:08'),
(8, 'Harry Potter i Kamień Filozoficzny', 'J.K. Rowling', 'Pierwsza część światowego fenomenu o młodym czarodzieju. Nastoletni Harry, wychowywany przez nieprzyjemnych krewnych, dowiaduje się w dniu swoich jedenastych urodzin, że jest czarodziejem. Trafia do Szkoły Magii i Czarodziejstwa w Hogwarcie, gdzie poznaje prawdziwych przyjaciół, uczy się zaklęć, gra w Quidditcha i po raz pierwszy stawia czoła mrocznemu czarnoksiężnikowi, który zabił jego rodziców.', '1778420580_harrypotter.jpeg', 'Fantasy', 1997, '2026-05-10 15:30:08'),
(9, 'Duma i uprzedzenie', 'Jane Austen', 'Błyskotliwa i pełna humoru powieść o miłości, konwenansach i relacjach społecznych w XIX-wiecznej Anglii. Skupia się na losach pięciu sióstr Bennet, a w szczególności na inteligentnej i niezależnej Elżbiecie. Jej skomplikowana relacja z dumnym i zamożnym panem Darcym to mistrzowski pokaz tego, jak pierwsze wrażenie, uprzedzenia i plotki mogą wpływać na nasze oceny innych ludzi.', '1778420629_janeAusten.jpg', 'Romans', 1813, '2026-05-10 15:30:08'),
(10, 'Diuna', 'Frank Herbert', 'Epicka opowieść z gatunku science fiction. Akcja toczy się na pustynnej, nieprzyjaznej planecie Arrakis (Diunie), która jest jedynym we wszechświecie źródłem melanżu – najcenniejszej substancji przedłużającej życie i umożliwiającej podróże kosmiczne. Młody Paul Atryda musi zmierzyć się z politycznymi intrygami, zdradą i surową naturą planety, by wypełnić swoje przeznaczenie.', '1778420661_Dune.webp', 'Sci-Fi', 1965, '2026-05-10 15:30:08'),
(11, 'Mistrz i Małgorzata', 'Michaił Bułhakow', 'Wielowątkowa, magiczna i satyryczna powieść Bułhakowa. Do stalinowskiej, ateistycznej Moskwy przybywa Szatan (Woland) ze swoją niesamowitą świtą, siejąc chaos i demaskując hipokryzję mieszkańców. Równolegle toczy się wzruszająca historia miłosna tytułowego Mistrza i Małgorzaty oraz opowieść o Poncjuszu Piłacie i ostatnich dniach Jeszui Ha-Nocri (Jezusa).', '1778420692_master.webp', 'Powieść', 1967, '2026-05-10 15:30:08');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
