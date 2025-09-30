<?php
/**
 * Accessibility Toolbar Template Part
 */

$show_accessibility_toolbar = get_acf_option('show_accessibility_toolbar', true);
if (!$show_accessibility_toolbar) return;
?>

<!-- Accessibility toolbar -->
<div class="accessibility-bar">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <span><?php echo get_acf_option('accessibility_toolbar_text', 'Accessibility Tools:'); ?></span>
        <div class="accessibility-tools">
            <button aria-label="Increase text size" onclick="adjustFontSize(1)">
                <i class="fas fa-text-height"></i> <span><?php echo get_acf_option('text_increase_label', 'Text +'); ?></span>
            </button>
            <button aria-label="Decrease text size" onclick="adjustFontSize(-1)">
                <i class="fas fa-text-height"></i> <span><?php echo get_acf_option('text_decrease_label', 'Text -'); ?></span>
            </button>
            <button aria-label="High contrast mode" onclick="toggleContrast()">
                <i class="fas fa-adjust"></i> <span><?php echo get_acf_option('contrast_label', 'Contrast'); ?></span>
            </button>
            <button aria-label="Read page aloud" onclick="readAloud()">
                <i class="fas fa-volume-up"></i> <span><?php echo get_acf_option('read_aloud_label', 'Read Aloud'); ?></span>
            </button>
        </div>
    </div>
</div>
