CREATE DATABASE IF NOT EXISTS tltech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tltech;

DROP TABLE IF EXISTS stats, team, timeline, directions, vacancies, offices, perks, clients, hero, contact, settings;

CREATE TABLE hero (
  id TINYINT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  subtitle VARCHAR(500) NOT NULL,
  `since` VARCHAR(100) NOT NULL
);
CREATE TABLE contact (
  id TINYINT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  subtitle VARCHAR(500) NOT NULL,
  button_text VARCHAR(100) NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT ''
);
CREATE TABLE settings (
  skey VARCHAR(100) PRIMARY KEY,
  svalue VARCHAR(500) NOT NULL
);
CREATE TABLE stats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `value` VARCHAR(100) NOT NULL,
  label VARCHAR(255) NOT NULL
);
CREATE TABLE team (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  position VARCHAR(255) NOT NULL,
  photo VARCHAR(255) NOT NULL,
  telegram VARCHAR(255) NOT NULL DEFAULT '',
  vk VARCHAR(255) NOT NULL DEFAULT ''
);
CREATE TABLE timeline (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `year` VARCHAR(20) NOT NULL,
  name VARCHAR(255) NOT NULL,
  badge VARCHAR(50) NOT NULL DEFAULT '',
  description TEXT NOT NULL
);
CREATE TABLE directions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  technologies TEXT NOT NULL,
  description TEXT NOT NULL
);
CREATE TABLE vacancies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  format VARCHAR(100) NOT NULL DEFAULT '',
  url VARCHAR(255) NOT NULL DEFAULT ''
);
CREATE TABLE offices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  city VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  photo VARCHAR(255) NOT NULL
);
CREATE TABLE perks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL
);
CREATE TABLE clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  logo VARCHAR(255) NOT NULL
);

INSERT INTO hero (id, title, subtitle, `since`) VALUES (1, 'TL:TECH', 'Стабильно растём и принимаем новые вызовы TravelTech индустрии', 'с 2008 года');
INSERT INTO stats (id, `value`, label) VALUES (1, '300+', 'сотрудников в техотделе и более 700 в компании');
INSERT INTO stats (id, `value`, label) VALUES (2, '12 000+', 'клиентов работают с нами');
INSERT INTO stats (id, `value`, label) VALUES (3, 'топ-50', 'в рейтинге работодателей hh.ru 2022–2024 гг.');
INSERT INTO stats (id, `value`, label) VALUES (4, '>1,5 млн', 'гостей в месяц бронируют через TravelLine');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (1, 'Юра Костин', 'CPO', '/image/team/placeholder.svg', '', '');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (2, 'Ваня Потехин', 'старший руководитель проектов', '/image/team/placeholder.svg', '', '');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (3, 'Костя Дмитриев', 'специалист по информационным системам', '/image/team/placeholder.svg', '', '');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (4, 'Лена Мочалова', 'руководитель HR-отдела', '/image/team/placeholder.svg', '', '');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (5, 'Гасан Агаев', 'руководитель проекта', '/image/team/placeholder.svg', '', '');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (6, 'Таня Глазырина', 'продуктовый дизайнер', '/image/team/placeholder.svg', '', '');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (7, 'Саша Очеев', 'инженер-программист', '/image/team/placeholder.svg', '', '');
INSERT INTO team (id, name, position, photo, telegram, vk) VALUES (8, 'Настя Волкова', 'руководитель отдела дизайна', '/image/team/placeholder.svg', '', '');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (1, '2008', 'Основание', 'B2B', 'Компания TravelLine начала свой путь в Йошкар-Оле.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (2, '2009', 'Модуль бронирования', 'B2C', 'Форма бронирования для сайта отеля — соединяем гостя и гостиницу напрямую.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (3, '2011', 'Интеграция с АСУ', 'B2B', 'Синхронизация броней, цен и доступности с системами управления гостиницей.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (4, '2013', 'Менеджер каналов', 'B2B', 'Единая синхронизация цен и квот отеля со 130+ каналами продаж.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (5, '2015', 'Модуль «Отель»', 'B2C', 'Личный кабинет и витрина для прямых продаж номеров и услуг гостям.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (6, '2016', 'WebPMS', 'B2B', 'Облачная система управления отелем — доступ к бронированиям из любой точки мира.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (7, '2018', 'Аналитика и отчёты', 'B2B', 'Инструменты статистики и прогнозирования загрузки для отельеров.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (8, '2020', 'Решения для сетей', 'B2B', 'Управление несколькими объектами и сетями отелей в одном интерфейсе.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (9, '2022', 'Приложение для гостей', 'B2C', 'Мобильное бронирование и онлайн-заселение для путешественников.');
INSERT INTO timeline (id, `year`, name, badge, description) VALUES (10, '2024', 'Partner API', 'B2B', 'Публичные API-компоненты платформы для интеграции внешних систем.');
INSERT INTO directions (id, title, technologies, description) VALUES (1, 'Backend', 'C#, .NET, PostgreSQL, Redis, RabbitMQ, ClickHouse', 'Разрабатываем мозг клиентских и платформенных сервисов компании: серверная часть, базы данных, быстрые и безопасные API, высокие нагрузки.');
INSERT INTO directions (id, title, technologies, description) VALUES (2, 'Frontend', 'React 19, TypeScript, Vite, SASS, Jest', 'Основной проект — форма бронирования B2C, которой пользуются около миллиона человек в месяц. Развиваем и переписываем на современный стек.');
INSERT INTO directions (id, title, technologies, description) VALUES (3, 'Тестирование', 'Java, Selenium, TestNG, Postman, Jenkins', 'Внимательные и дотошные специалисты. Участвуют на всех этапах создания продукта — от анализа требований до деплоя в продакшен.');
INSERT INTO directions (id, title, technologies, description) VALUES (4, 'Аналитика', 'Python, MS SQL, ClickHouse, Power BI', 'Упорядочивают хаос и помогают командам принимать решения на основе данных. Строят отчёты и разрабатывают собственные аналитические инструменты.');
INSERT INTO vacancies (id, title, format, url) VALUES (1, 'Senior Site Reliability Engineer (SRE)', 'удалённо', 'https://hh.ru/');
INSERT INTO vacancies (id, title, format, url) VALUES (2, 'Аналитик данных (финансовое направление)', 'удалённо', 'https://hh.ru/');
INSERT INTO vacancies (id, title, format, url) VALUES (3, 'Python Developer, AI team', 'Йошкар-Ола', 'https://hh.ru/');
INSERT INTO offices (id, city, description, photo) VALUES (1, 'Йошкар-Ола', 'Главный офис компании на берегу Малой Кокшаги.', '/image/office/placeholder.svg');
INSERT INTO offices (id, city, description, photo) VALUES (2, 'Казань', 'Офис в центре города, рядом с метро.', '/image/office/placeholder.svg');
INSERT INTO offices (id, city, description, photo) VALUES (3, 'Санкт-Петербург', 'Офис для команд, которым удобнее работать из Питера.', '/image/office/placeholder.svg');
INSERT INTO perks (id, title, description) VALUES (1, 'Онбординг в компанию', 'Наставник и понятный план на первые недели помогают быстро влиться в работу.');
INSERT INTO perks (id, title, description) VALUES (2, 'Поездки и обучение', 'Курсы, конференции и мастер-классы за счёт компании, корпоративная библиотека.');
INSERT INTO perks (id, title, description) VALUES (3, 'Рост и грейды', 'Регулярные встречи один на один, прозрачные грейды, пересмотр зарплаты и задач.');
INSERT INTO perks (id, title, description) VALUES (4, 'Здоровье и спорт', 'ДМС со стоматологией, компенсация спорта и тренажёрный зал прямо в офисе.');
INSERT INTO perks (id, title, description) VALUES (5, 'Обед', 'Кормим в офисе за счёт компании, а удалёнщикам компенсируем затраты на обеды.');
INSERT INTO perks (id, title, description) VALUES (6, 'Бонусы', 'Премии, мерч, поддержка на важные события и ежегодный бонус на технику.');
INSERT INTO perks (id, title, description) VALUES (7, 'Околорабочая жизнь', 'Клубы по интересам, корпоративы, спортивные команды и вечера настолок.');
INSERT INTO perks (id, title, description) VALUES (8, 'Обустройство удалёнки', 'Помогаем оборудовать домашнее рабочее место всем необходимым.');
INSERT INTO perks (id, title, description) VALUES (9, 'Гибкий график', 'Сам выбираешь удобное время старта дня и формат работы: офис или удалёнка.');
INSERT INTO clients (id, name, logo) VALUES (1, 'Яндекс', '/image/clients/placeholder.svg');
INSERT INTO clients (id, name, logo) VALUES (2, 'Островок', '/image/clients/placeholder.svg');
INSERT INTO clients (id, name, logo) VALUES (3, 'Суточно.ru', '/image/clients/placeholder.svg');
INSERT INTO clients (id, name, logo) VALUES (4, 'Забронируй', '/image/clients/placeholder.svg');
INSERT INTO contact (id, title, subtitle, button_text, image) VALUES (1, 'Напиши нам', 'Если заполнишь форму, наш прекрасный эйчар с тобой свяжется', 'Отправить', '/image/contact/placeholder.svg');
INSERT INTO settings (skey, svalue) VALUES ('team_title', 'Любим и бережём свою команду');
INSERT INTO settings (skey, svalue) VALUES ('team_subtitle', '300+ человек, которые вдохновляют своими достижениями');
INSERT INTO settings (skey, svalue) VALUES ('timeline_title', 'Развиваем платформу');
INSERT INTO settings (skey, svalue) VALUES ('directions_title', 'Направления');
INSERT INTO settings (skey, svalue) VALUES ('vacancies_title', 'Ищем прямо сейчас');
INSERT INTO settings (skey, svalue) VALUES ('perks_title', 'Плюшки и всё такое');
INSERT INTO settings (skey, svalue) VALUES ('offices_title', 'Работай как удобно');
INSERT INTO settings (skey, svalue) VALUES ('offices_subtitle', 'Наши офисы в Йошкар-Оле, Казани и Санкт-Петербурге, а удалённые сотрудники — более чем в 30 городах');
INSERT INTO settings (skey, svalue) VALUES ('clients_title', 'Нам доверяют');