<?php
require_once __DIR__ . '/db.php';

function get_categories() {
    $conn = get_db_connection();
    $sql = "SELECT id, name, slug FROM categories ORDER BY name ASC";
    $result = $conn->query($sql);
    $categories = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    return $categories;
}

function get_recent_articles($limit = 3, $offset = 0) { // Added offset for potential pagination
    $conn = get_db_connection();
    $limit = intval($limit);
    $offset = intval($offset);
    $sql = "SELECT a.id, a.title, a.slug, a.excerpt, a.image_path, a.published_at, c.name as category_name, c.slug as category_slug
            FROM articles a
            JOIN categories c ON a.category_id = c.id
            WHERE a.published_at <= NOW()
            ORDER BY a.published_at DESC
            LIMIT ? OFFSET ?"; // Added OFFSET

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset); // Bind two integers
    $stmt->execute();
    $result = $stmt->get_result();
    $articles = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $articles[] = $row;
        }
    }
    $stmt->close();
    return $articles;
}

// NEW FUNCTION: Get articles by category slug
function get_articles_by_category_slug($category_slug, $limit = 12, $exclude_article_id = 0) { // Increased default limit
    $conn = get_db_connection();
    $limit = intval($limit);
    $exclude_article_id = intval($exclude_article_id);

    $sql = "SELECT a.id, a.title, a.slug, a.excerpt, a.image_path, a.published_at, c.name as category_name, c.slug as category_slug
            FROM articles a
            JOIN categories c ON a.category_id = c.id
            WHERE c.slug = ? AND a.published_at <= NOW()";
    if ($exclude_article_id > 0) {
        $sql .= " AND a.id != ?";
    }
    $sql .= " ORDER BY a.published_at DESC LIMIT ?";

    $stmt = $conn->prepare($sql);
    if ($exclude_article_id > 0) {
        $stmt->bind_param("sii", $category_slug, $exclude_article_id, $limit);
    } else {
        $stmt->bind_param("si", $category_slug, $limit);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $articles_by_category = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $articles_by_category[] = $row;
        }
    }
    $stmt->close();
    return $articles_by_category;
}


function get_article_by_slug($slug) {
    $conn = get_db_connection();
    $sql = "SELECT a.*, c.name as category_name, c.slug as category_slug
            FROM articles a
            JOIN categories c ON a.category_id = c.id
            WHERE a.slug = ? AND a.published_at <= NOW()
            LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
    $stmt->close();
    return $article;
}


function get_category_details_by_slug($slug) {
    $conn = get_db_connection();
    $sql = "SELECT id, name, slug FROM categories WHERE slug = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $category = $result->fetch_assoc();
    $stmt->close();
    return $category; // Returns category details or null if not found
}



function search_articles($search_term, $limit = 10, $offset = 0) {
    $conn = get_db_connection();
    $search_term_like = "%" . $conn->real_escape_string($search_term) . "%"; // Prepare for LIKE query
    $limit = intval($limit);
    $offset = intval($offset);

    $articles = [];

    // Basic search: matches title or excerpt or content
    // For more advanced search (full-text, relevance), you'd use MySQL FULLTEXT indexes
    // or a dedicated search engine like Elasticsearch/Algolia.
    $sql = "SELECT a.id, a.title, a.slug, a.excerpt, a.image_path, a.published_at, 
                   c.name as category_name, c.slug as category_slug
            FROM articles a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE (a.title LIKE ? OR a.excerpt LIKE ? OR a.content LIKE ?)
            AND a.published_at <= NOW()
            ORDER BY a.published_at DESC
            LIMIT ? OFFSET ?";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssii", $search_term_like, $search_term_like, $search_term_like, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $articles[] = $row;
            }
        }
        $stmt->close();
    } else {
        // Log error: $conn->error
        error_log("Search articles prepare statement failed: " . $conn->error);
    }
    // $conn->close(); // Don't close shared connection here

    return $articles;
}
?>
