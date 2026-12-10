# My Developer Tool: Bird SQL Generator

**Author:** Daniel Filz

## What it helps me do

This tool generates reusable PHP PDO INSERT and SELECT snippets for a database table. It saves time by reducing repetitive typing and helps prevent common mistakes when building database queries.

## Run it

Entry file: `index.php`

Open the page on my web host and enter:

- A table name
- One or more field names separated by commas
- An operation (INSERT or SELECT)

Click **Generate code** to create a PDO snippet.

Limits:

- Field names must contain only letters, numbers, and underscores.
- Maximum 12 fields.
- SELECT assumes the table uses an `id` column as its primary key.

## My personal functional feature

**Custom Example ID**

I added a field that allows the user to choose the `lookup_id` value used in generated SELECT examples.

To test it:

1. Choose SELECT.
2. Enter an Example ID such as `42`.
3. Click Generate code.

The generated code will contain:

```php
'lookup_id' => 42,
```

instead of the default value.

## Two AI development notes

**AI tool or checkpoint used:** Sandbox 2 PDO Generator Checkpoint

**Prompt 1 — build or understand:**

> Add support for a custom Example ID field that changes the generated lookup_id value in SELECT snippets.

**What I did with the response:**

I updated the generator so the SELECT example uses the value entered by the user.

**Prompt 2 — improve or repair:**

> Help validate that Example ID is a positive whole number.

**What I did with the response:**

I added validation that displays an error message when the user enters 0 or a non-numeric value.

## Three quick checks

| Check | Input or action | Expected result | Actual result |
| --- | --- | --- | --- |
| Normal use | Table: birds, Fields: common_name, scientific_name, Operation: INSERT | INSERT PDO snippet generated | INSERT PDO snippet generated successfully |
| Different valid input | Operation: SELECT, Example ID: 42 | Generated code contains lookup_id = 42 | Generated code contained lookup_id = 42 |
| Blank or invalid input | Example ID: 0 | Validation message displayed | "Example ID must be a positive whole number." displayed |

## How it works — three sentences in my own words

1. The user enters a table name, field names, and the type of database operation they want to generate.
2. The `generateSnippet()` function validates the inputs and builds the appropriate PDO code as a text string.
3. The generated snippet is displayed in the textarea and can be copied with the Copy Code button.

## One last thought

If I continue improving this tool, I would add UPDATE statement generation so it can create all common CRUD database snippets.