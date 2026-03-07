import pandas as pd
import numpy as np
from sqlalchemy import create_engine

# -------- SETTINGS --------

CSV_FILE = "patents.csv"

DB_USER = "postgres"
DB_PASSWORD = "admin@123"
DB_HOST = "127.0.0.1"
DB_PORT = "5432"
DB_NAME = "google_patent_db"

TABLE_NAME = "patents"

# -------- LOAD CSV --------

print("Loading CSV...")

# Read the first few lines to check for "search URL"
with open(CSV_FILE, 'r', encoding='utf-8') as f:
    first_line = f.readline()

skip_rows = 0
if "search URL" in first_line:
    skip_rows = 1

# skip_rows + 1 to skip the header row as well, since we define columns manually
df = pd.read_csv(CSV_FILE, skiprows=skip_rows + 1, header=None)

print(f"CSV Loaded Successfully (skipped {skip_rows} search URL row)")

# -------- CLEAN COLUMN NAMES --------

print("Cleaning column names...")

df.columns = [
    "id",
    "title",
    "assignee",
    "inventor_author",
    "priority_date",
    "filing_date",
    "publication_date",
    "grant_date",
    "result_link",
    "figure_link"
]

# -------- CONVERT DATE COLUMNS --------

print("Converting date columns...")

date_columns = [
    "priority_date",
    "filing_date",
    "publication_date",
    "grant_date"
]

for col in date_columns:
    df[col] = pd.to_datetime(df[col], errors="coerce")

# -------- BASIC DATA VALIDATION --------

print("Checking for missing values...")

print(df.isnull().sum())

print("Dataset shape:", df.shape)

import urllib.parse
# -------- CONNECT TO POSTGRESQL --------

print("Connecting to PostgreSQL...")

# URL encode the password in case it contains special characters (@, :, etc.)
encoded_password = urllib.parse.quote_plus(DB_PASSWORD)

engine = create_engine(
    f"postgresql://{DB_USER}:{encoded_password}@{DB_HOST}:{DB_PORT}/{DB_NAME}"
)

print("Connected to database")

# -------- IMPORT DATA --------

print("Importing data to PostgreSQL...")

# Use 'replace' to ensure the table schema matches the DF and data is actually written
df.to_sql(
    TABLE_NAME,
    engine,
    if_exists="replace",
    index=False,
    chunksize=1000
)

print("Data imported successfully!")

from sqlalchemy import text

# -------- VERIFY IMPORT --------

with engine.connect() as conn:
    result = conn.execute(text(f"SELECT COUNT(*) FROM {TABLE_NAME}"))
    count = result.fetchone()[0]

# Use a safe print for Windows console which might not support all Unicode characters
try:
    print(f"Total rows in table: {count}")
except UnicodeEncodeError:
    print("Data imported successfully, but total row count contains non-ASCII characters.")

print("Import completed!")