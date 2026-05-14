# Light Project ⚡️

Ein professionelles PHP 8.2 Backend, das ohne Frameworks ("lightweight") nach dem Prinzip der bestmöglichen, aber einfachsten Implementierung entwickelt wurde. Dieses Projekt demonstriert moderne Softwarearchitektur (OOP, MVC, Middleware, Event-System) in einer Docker-Umgebung.

## 🚀 Kern-Features

- **Custom Router:** Sauberes URL-Handling mit Unterstützung für HTTP-Methoden.
- **Middleware-System:** Integrierte Authentifizierung und Request-Filterung.
- **Event Manager:** Entkoppelte Programmlogik durch das Observer-Pattern (Hooks/Listeners).
- **Custom PHP Environment:** Vollständig containerisiert mit optimierter `custom.ini`.
- **Repository Pattern:** Saubere Trennung zwischen Datenbank-Logik und Controllern.

## 🛠 Tech Stack

- **Sprache:** PHP 8.2 (FPM)
- **Webserver:** Nginx (Alpine)
- **Datenbank:** MySQL 8.0
- **Virtualisierung:** Docker & Docker Compose

## 📁 Projektstruktur

```text
light-without-framework/
├── docker/                 # Infrastruktur-Konfiguration
│   ├── php/                # PHP-Einstellungen (custom.ini)
│   ├── nginx.conf          # Webserver-Konfiguration
│   └── php.Dockerfile      # Bauplan für den PHP-Container
├── migrations/             # SQL-Schemas (init.sql)
├── public/                 # Web-Einstiegspunkt (index.php)
├── routes/                 # Routen-Definitionen (api.php)
├── src/                    # Applikations-Logik
│   ├── Controllers/        # Request-Handler
│   ├── Core/               # System-Kern (Router, EventManager, etc.)
│   ├── Models/             # Datenzugriff (Repositories)
├── .env                    # Umgebungsvariablen
└── docker-compose.yml      # Docker-Orchestrierung