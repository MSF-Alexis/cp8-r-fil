-- R-FIL : jeu de contacts fictifs.
-- Domaines example.com et example.org réservés à la documentation (RFC 2606).
-- Le contact repère "Martin Claire" est utilisé par les tests du parcours.

SET NAMES utf8mb4;

INSERT INTO contacts (nom, prenom, email, ville, cree_le) VALUES
('Martin',   'Claire',  'claire.martin@example.com',   'Rouen',     '2026-09-01 09:00:00'),
('Bernard',  'Hugo',    'hugo.bernard@example.com',    'Le Havre',  '2026-09-01 09:05:00'),
('Dubois',   'Inès',    'ines.dubois@example.org',     'Caen',      '2026-09-02 10:10:00'),
('Thomas',   'Lucas',   'lucas.thomas@example.com',    'Évreux',    '2026-09-03 14:20:00'),
('Robert',   'Manon',   'manon.robert@example.org',    'Dieppe',    '2026-09-04 08:45:00'),
('Petit',    'Nathan',  'nathan.petit@example.com',    'Elbeuf',    '2026-09-05 11:30:00'),
('Durand',   'Léa',     'lea.durand@example.org',      'Fécamp',    '2026-09-08 16:00:00'),
('Leroy',    'Karim',   'karim.leroy@example.com',     'Vernon',    '2026-09-09 13:15:00'),
('Moreau',   'Sofia',   'sofia.moreau@example.org',    'Lisieux',   '2026-09-10 09:40:00'),
('Simon',    'Théo',    'theo.simon@example.com',      'Bernay',    '2026-09-11 15:50:00');
