<?php
/**
 * Bilingual 18+ gate. Printed on every page; shown by the inline <head>
 * script (class "gate-on") until the visitor confirms. Remembered 30 days.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="age-gate" class="age-gate t-pink" role="dialog" aria-modal="true" aria-labelledby="gate-q" hidden>
	<div class="age-gate__card">
		<?php echo yugen_logo( 'green', array( 'alt' => 'Yugen', 'sizes' => '200px', 'fetchpriority' => 'auto', 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( yugen_gate( 'yugen_gate_jp' ) ) : ?>
			<p class="jp age-gate__jp" lang="ja"><?php echo esc_html( yugen_gate( 'yugen_gate_jp' ) ); ?></p>
		<?php endif; ?>
		<span class="age-gate__rule" aria-hidden="true"></span>
		<div class="age-gate__ask">
			<h2 id="gate-q" class="display age-gate__q" lang="en"><?php echo esc_html( yugen_gate( 'yugen_gate_question' ) ); ?></h2>
			<p class="body-sm" lang="vi"><?php echo esc_html( yugen_gate( 'yugen_gate_question_vi' ) ); ?></p>
			<div class="age-gate__actions">
				<button type="button" class="btn btn--solid" data-gate="yes"><?php echo esc_html( yugen_gate( 'yugen_gate_yes' ) ); ?></button>
				<button type="button" class="btn btn--ghost" data-gate="no"><?php echo esc_html( yugen_gate( 'yugen_gate_no' ) ); ?></button>
			</div>
		</div>
		<div class="age-gate__denied" hidden>
			<h2 class="display age-gate__q" lang="en" tabindex="-1"><?php echo esc_html( yugen_gate( 'yugen_gate_denied' ) ); ?></h2>
			<p class="body-sm"><?php echo esc_html( yugen_gate( 'yugen_gate_denied_text' ) ); ?></p>
			<button type="button" class="link-btn" data-gate="back"><?php echo esc_html( yugen_gate( 'yugen_gate_back' ) ); ?></button>
		</div>
		<?php if ( yugen_gate( 'yugen_gate_fineprint' ) ) : ?>
			<p class="fineprint age-gate__fine" lang="en"><?php echo esc_html( yugen_gate( 'yugen_gate_fineprint' ) ); ?></p>
		<?php endif; ?>
	</div>
</div>
