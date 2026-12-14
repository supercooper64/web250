### Student README questions

#### 1. Why use scientific names and http_build_query() instead of concatenating raw input?

Scientific names provide a unique identifier for each bird species and reduce ambiguity that can occur with common names. Using scientific names improves the accuracy of API search results.

http_build_query() safely URL-encodes query parameters and creates a properly formatted query string. This prevents errors caused by spaces or special characters and avoids manually concatenating values into a URL.

#### 2. What does json_decode($body, true) do, and why is results a nested array?

json_decode($body, true) converts a JSON response into a PHP associative array. This allows the application to access API data using array notation.

The results element is a nested array because the API returns multiple observations. Each observation contains additional arrays that store information such as taxon details, photos, licenses, and attribution data.

#### 3. Why check the photo license rather than the observation license?

The observation and photograph may have different licenses. The application must verify that the photograph itself is licensed for reuse. Checking the photo license ensures the displayed image meets the assignment requirements and respects the photographer's license terms.

#### 4. Why use a separate API service and a cache? What is the difference between api and cache on screen?

Using a separate API service keeps external API logic separate from page display and database code. This improves organization, maintainability, and testing.

The cache stores photo metadata locally so the application does not need to contact the API every time a bird page is viewed. This improves performance and reduces unnecessary requests.

api indicates photo information was retrieved directly from the iNaturalist API.
cache indicates photo information was loaded from the local cache instead of making a new API request.

#### 5. How does the application handle API failures or missing photos?

When the iNaturalist API is unreachable, returns no exact taxon match, or has no photo under an allowed license (CC0 or CC BY), `public/bird.php` fails gracefully while normal bird details, session state, navigation, and role checks remain intact.

The private file cache in `private/photo_cache/` stores only photo metadata (not image files) and uses different expiration times depending on the result:

- 24 hours for a valid photo hit
- 15 minutes when no suitable result is found
- 1 minute after a network failure

A shared lock and a one-second gate limit outbound requests per installation. If a photo is later removed remotely, alt text and the original photo/license link remain available until the cached metadata expires.

### Testing notes

- **Bird 1 (`[Common name — Scientific name]`):** Loaded `public/bird.php?id=[id]` first time; source showed `api`, photo rendered with credit and `[CC0 / CC BY]` link, and metadata saved in `private/photo_cache/`.
- **Bird 2 (`[Common name — Scientific name]`):** Loaded `public/bird.php?id=[id]` first time; source showed `api` with exact taxon match, photo, credit, and license link. Confirmed the bird list and navigation triggered no API calls.
- **Cache hit (`[Bird 1 scientific name]`):** Reloaded `public/bird.php?id=[id]` within 24 hours; source switched from `api` to `cache` with the same image, credit, and link.
- **Fallback test (`[Unmatched species or offline test]`):** Tested `[no suitable photo / network failure]`; bird details and permissions stayed intact and the result cached for `[15 minutes / 1 minute]`.
