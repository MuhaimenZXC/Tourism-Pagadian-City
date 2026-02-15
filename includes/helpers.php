<?php
/**
 * Shared helper: get_asset()
 * Returns the file path for a site asset, falling back to a default if not in DB.
 */
function get_asset($key, $assets)
{
    $defaults = [
        'home_bg'        => 'assets/images/home-bg.png',
        'about_hero'     => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6c/Pagadian_City_Hall_at_Night.jpg/1200px-Pagadian_City_Hall_at_Night.jpg',
        'cat_attractions' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4',
        'cat_dining'     => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836',
        'cat_nature'     => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e',
        'cat_hotels'     => 'https://images.unsplash.com/photo-1566073771259-6a8506099945',
        'cat_history'    => 'https://images.unsplash.com/photo-1580252250153-f363ed37452d',
        'guide_best_time' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
        'guide_food'     => 'https://images.unsplash.com/photo-1559339352-11d035aa65de',
        'guide_transport' => 'https://images.unsplash.com/photo-1464851707681-f9d5fdaccea8',
        'rotunda_img'    => 'https://images.unsplash.com/photo-1544928147-79a2e746b50d',
        'dao_dao_img'    => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb',
        'puting_balas_img' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e'
    ];
    return (!empty($assets[$key])) ? $assets[$key] : ($defaults[$key] ?? '');
}
