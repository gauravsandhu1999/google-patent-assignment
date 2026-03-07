# Patent API Assignment

This repository contains the completed Patent API application built using CakePHP 5, integrating a PostgreSQL database and a python script for data importation.

## Prerequisites
- PHP 8.1+
- Composer
- PostgreSQL
- Docker & Docker Compose (optional for containerized deployment)

## How to Run Locally

1. **Install Dependencies:**
   Run `composer install` inside the application root.

2. **Database Setup:**
   Ensure PostgreSQL is running. 
   Create a database named `google_patent_db`.
   Configure the database connection in `config/.env` or `config/app_local.php`.

3. **Data Import:**
   A Python script is provided to import the data from a provided `patents.csv`.
   Run the python script:
   ```bash
   cd scripts
   python import_csv.py
   ```

4. **Start the Server:**
   ```bash
   bin/cake server
   ```
   The application will be accessible at `http://localhost:8765`.

## How to Run with Docker

A `Dockerfile` and `docker-compose.yml` are provided in the root directory. This provisions an Apache/PHP web container and a PostgreSQL database container.

1. **Start the containers:**
   ```bash
   docker-compose up -d
   ```
   The application will be accessible at `http://localhost:8765`.

2. **Initial Setup (inside Docker):**
   *(If not already mapped from local)* You may need to run composer install and the data import script inside the container setup. 

## API Endpoints

1. **Summary** (`GET /summary`)
   Returns the total patent count, mean publication year, median publication year, standard deviation, a frequency distribution of the top assignees, and patents distribution per year.

   **Example Request:** `http://localhost:8765/summary`
   
   **Example Response:**
   ```json
   {
	"summary": {
		"total_patents": 120,
		"mean_year": 2021.5,
		"median_year": 2022.0,
		"std_year": 2.1,
		"patents_per_year": [
			{"year": 2021, "count": 10},
			{"year": 2022, "count": 15}
		],
		"top_assignees": [
			{"assignee": "Google", "count": 12},
			{"assignee": "IBM", "count": 8}
		]
	}
   }
   ```

2. **Query** (`GET /query`)
   Queries the patents data with optional filters for `assignee` and `year`. Returns up to 20 results. Note: `year` parameter must be numeric.
   
   **Parameters:**
   - `assignee` (string): Filter patents by the assignee company.
   - `year` (integer): Filter patents by the exact publication year.
   
   **Example Request:** `http://localhost:8765/query?assignee=Google`
   **Example Request:** `http://localhost:8765/query?year=2022`
   
   **Example Response:**
   ```json
   {
	"data": [
		{
			"id": "US-1234567-B2",
			"title": "Machine Learning Automation",
			"assignee": "Google",
			"publication_date": "2022-05-15T00:00:00+00:00"
		}
	]
   }
   ```

## Postman Collection
A file named `postman_collection.json` is provided. Import this into Postman to quickly test all API routes locally.
