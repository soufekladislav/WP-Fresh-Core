<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Extend the ordinary public RSS2 feed without changing its URLs or content. */
final class Fresh_Core_RSS {
    public static function init(): void {
        add_action( 'rss2_item', array( __CLASS__, 'featured_image' ) );
    }

    public static function featured_image(): void {
        $post = get_post();
        if ( ! $post || 'post' !== $post->post_type || 'publish' !== $post->post_status || '' !== (string) $post->post_password ) { return; }
        if ( ! apply_filters( 'fresh_core_rss_featured_image_enabled', true, $post->ID ) ) { return; }
        $attachment = (int) get_post_thumbnail_id( $post->ID );
        if ( ! $attachment || ! wp_attachment_is_image( $attachment ) ) { return; }
        $image = wp_get_attachment_image_src( $attachment, 'medium_large' );
        if ( ! $image || empty( $image[0] ) ) { return; }
        $url = esc_url_raw( $image[0], array( 'https', 'http' ) );
        $parts = wp_parse_url( $url );
        if ( ! is_array( $parts ) || empty( $parts['host'] ) || empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) || isset( $parts['user'] ) || isset( $parts['pass'] ) ) { return; }
        // Local namespace avoids duplicate namespace declarations on RSS root.
        // Do not change enclosures: they may already contain podcasts or video.
        echo "\n\t\t<media:thumbnail xmlns:media=\"http://search.yahoo.com/mrss/\" url=\"" . esc_xml( $url ) . '"';
        if ( ! empty( $image[1] ) ) { echo ' width="' . (int) $image[1] . '"'; }
        if ( ! empty( $image[2] ) ) { echo ' height="' . (int) $image[2] . '"'; }
        echo " />\n";
    }
}
