<?php
// Requires variables: $page, $total_pages

// Prevent direct access
if (!defined('PAGINATION_INCLUDED')) {
    define('PAGINATION_INCLUDED', true);
}
?>

<style>
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    margin-top: 1.5rem;
    padding: 1rem 1.5rem 1.5rem 1.5rem;
    flex-wrap: wrap;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}
.pagination-controls {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}
.page-btn {
    background: rgba(30, 41, 59, 0.7);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #cbd5e1;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.2s;
}
.page-btn:hover:not(.disabled):not(.active) {
    background: rgba(255, 255, 255, 0.1);
    color: #f1f5f9;
}
.page-btn.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
    cursor: default;
}
.page-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

<div class="pagination-container">
    <?php $query_params = $_GET; ?>
    
    <form method="GET" id="limitForm" style="display: flex; align-items: center; gap: 0.5rem;">
        <?php 
        foreach($query_params as $k => $v) {
            if($k !== 'limit' && $k !== 'page') {
                echo "<input type='hidden' name='".htmlspecialchars($k)."' value='".htmlspecialchars($v)."'>";
            }
        }
        ?>
        <label style="color: #94a3b8; font-size: 0.85rem;">Rows per page:</label>
        <select name="limit" onchange="document.getElementById('limitForm').submit()" style="background: rgba(15,23,42,0.6); border: 1px solid rgba(255,255,255,0.1); color: #f1f5f9; padding: 0.3rem; border-radius: 6px; font-size: 0.85rem; outline: none; cursor: pointer;">
            <option value="10" <?php echo (isset($limit) && $limit == 10) ? 'selected' : ''; ?>>10</option>
            <option value="25" <?php echo (isset($limit) && $limit == 25) ? 'selected' : ''; ?>>25</option>
            <option value="50" <?php echo (isset($limit) && $limit == 50) ? 'selected' : ''; ?>>50</option>
            <option value="100" <?php echo (isset($limit) && $limit == 100) ? 'selected' : ''; ?>>100</option>
        </select>
    </form>

    <div class="pagination-controls">
    <?php
    $query_params = $_GET; // Reset array for buttons
    
    // Previous Button
    $query_params['page'] = $page - 1;
    $prev_url = '?' . http_build_query($query_params);
    if ($page > 1) {
        echo "<a href=\"{$prev_url}\" class=\"page-btn\"><i class=\"fa-solid fa-chevron-left\"></i> Prev</a>";
    } else {
        echo "<span class=\"page-btn disabled\"><i class=\"fa-solid fa-chevron-left\"></i> Prev</span>";
    }

    // Page Numbers
    $start_page = max(1, $page - 2);
    $end_page = min($total_pages, $page + 2);

    if ($start_page > 1) {
        $query_params['page'] = 1;
        echo "<a href=\"?" . http_build_query($query_params) . "\" class=\"page-btn\">1</a>";
        if ($start_page > 2) {
            echo "<span class=\"page-btn disabled\">...</span>";
        }
    }

    for ($i = $start_page; $i <= $end_page; $i++) {
        $query_params['page'] = $i;
        $active = ($i === $page) ? 'active' : '';
        echo "<a href=\"?" . http_build_query($query_params) . "\" class=\"page-btn {$active}\">{$i}</a>";
    }

    if ($end_page < $total_pages) {
        if ($end_page < $total_pages - 1) {
            echo "<span class=\"page-btn disabled\">...</span>";
        }
        $query_params['page'] = $total_pages;
        echo "<a href=\"?" . http_build_query($query_params) . "\" class=\"page-btn\">{$total_pages}</a>";
    }

    // Next Button
    $query_params['page'] = $page + 1;
    $next_url = '?' . http_build_query($query_params);
    if ($page < $total_pages) {
        echo "<a href=\"{$next_url}\" class=\"page-btn\">Next <i class=\"fa-solid fa-chevron-right\"></i></a>";
    } else {
        echo "<span class=\"page-btn disabled\">Next <i class=\"fa-solid fa-chevron-right\"></i></span>";
    }
    ?>
    </div>
</div>
