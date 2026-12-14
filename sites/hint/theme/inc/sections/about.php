<?php
/**
 * Section: About the Congress (#about).
 *
 * Official theme, the three presentation paragraphs (event proposal, 2030
 * Agenda / SDG 10, SDG 4, 9 and 11) and the "hybrid event" block (in person
 * with 150 places, or online). Copy follows the organisers' brief, "Ajustes
 * finais v2" of 2026-12-05 (sites/hint/docs). Text in both languages goes
 * through hint_pick(); styles in assets/css/sections/about.css.
 *
 * @package HINT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output the About section.
 */
function hint_render_section_about() {
	$paragraphs = array(
		hint_pick(
			array(
				'pt' => 'O congresso oferece um espaço onde o conhecimento científico, a inovação e a responsabilidade social se encontram, apresentando tecnologias assistivas e outras soluções tecnológicas que promovem a autonomia, a acessibilidade e a qualidade de vida. O objetivo é aproximar os participantes de tecnologias que podem ajudar a superar barreiras físicas, funcionais, de comunicação e sociais, incentivando uma abordagem inclusiva baseada nos pontos fortes e na participação ativa de cada pessoa.',
				'en' => "The congress offers a space where scientific knowledge, innovation and social responsibility meet, showcasing assistive technology and other technological solutions that promote autonomy, accessibility and quality of life. It aims to bring participants closer to technologies that can help overcome physical, functional, communication and social barriers, encouraging an approach to inclusion grounded in each person's strengths and active participation.",
			)
		),
		hint_pick(
			array(
				'pt' => 'A proposta está alinhada com a Agenda 2030 para o Desenvolvimento Sustentável, estabelecida pela Organização das Nações Unidas (ONU), que reúne 17 Objetivos de Desenvolvimento Sustentável (ODS) voltados à construção de um mundo mais justo, inclusivo e sustentável. Nesse contexto, o congresso está especialmente relacionado ao ODS 10 – Redução das Desigualdades, que preconiza a inclusão social, econômica e política de todas as pessoas, independentemente da idade ou deficiência. A tecnologia é entendida como um meio de reduzir as desigualdades e ampliar as oportunidades de participação social.',
				'en' => 'The proposal is aligned with the 2030 Agenda for Sustainable Development, established by the United Nations (UN), which brings together 17 Sustainable Development Goals (SDGs) aimed at building a fairer, more inclusive and more sustainable world. In this context, the congress relates especially to SDG 10 – Reduced Inequalities, which calls for the social, economic and political inclusion of all people, regardless of age or disability. Technology is understood as a means of reducing inequalities and widening opportunities for social participation.',
			)
		),
		hint_pick(
			array(
				'pt' => 'O evento também se relaciona com o ODS 4 – Educação de Qualidade, ao promover o acesso ao conhecimento e o desenvolvimento de competências relacionadas à tecnologia; com o ODS 9 – Indústria, Inovação e Infraestrutura, ao incentivar a disseminação e o uso de soluções inovadoras e tecnologias assistivas; e com o ODS 11 – Cidades e Comunidades Sustentáveis, ao abordar recursos que tornam os ambientes mais acessíveis, inclusivos e seguros para idosos e pessoas com deficiência.',
				'en' => 'The event also relates to SDG 4 – Quality Education, by promoting access to knowledge and the development of technology-related skills; to SDG 9 – Industry, Innovation and Infrastructure, by encouraging the dissemination and use of innovative solutions and assistive technologies; and to SDG 11 – Sustainable Cities and Communities, by addressing resources that make environments more accessible, inclusive and safe for older people and people with disabilities.',
			)
		),
	);

	$modes = array(
		array(
			'title' => array(
				'pt' => 'Modalidade presencial',
				'en' => 'In person',
			),
			'note'  => array(
				'pt' => '150 vagas limitadas',
				'en' => '150 places, limited',
			),
			'text'  => array(
				'pt' => 'Participe presencialmente das palestras, dos painéis de discussão e de uma vivência prática com jogos virtuais e tecnologias interativas. Os participantes presenciais também poderão apresentar seus trabalhos científicos.',
				'en' => 'Attend the talks and panel discussions in person and join a hands-on session with virtual games and interactive technologies. In-person participants can also present their scientific papers.',
			),
		),
		array(
			'title' => array(
				'pt' => 'Modalidade on-line',
				'en' => 'Online',
			),
			'note'  => array(
				'pt' => 'Transmissão ao vivo',
				'en' => 'Live stream',
			),
			'text'  => array(
				'pt' => 'Acompanhe remotamente a transmissão das palestras e dos painéis de discussão do evento, com acesso ao conteúdo científico sem participação na vivência prática. Esta modalidade não contempla a apresentação presencial de trabalhos.',
				'en' => 'Follow the live stream of the talks and panel discussions remotely, with access to the scientific content but without the hands-on session. This option does not include in-person paper presentation.',
			),
		),
	);
	?>
	<section class="hint-section hint-section--about" id="about" aria-labelledby="about-title">
		<div class="hint-section__inner">
			<?php
			hint_render_section_heading(
				hint_pick(
					array(
						'pt' => 'Sobre',
						'en' => 'About',
					)
				),
				hint_pick(
					array(
						'pt' => 'Sobre o congresso',
						'en' => 'About the Congress',
					)
				),
				'about-title'
			);
			?>
			<div class="hint-about__body">
				<p class="hint-section__lead"><?php echo esc_html( hint_get_event_theme() ); ?></p>
				<div class="hint-about__copy">
					<?php foreach ( $paragraphs as $paragraph ) : ?>
						<p class="hint-section__text"><?php echo esc_html( $paragraph ); ?></p>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="hint-about__hybrid">
				<h3 class="hint-about__hybrid-title" id="about-hybrid-title">
					<?php
					echo esc_html(
						hint_pick(
							array(
								'pt' => 'Evento híbrido',
								'en' => 'Hybrid event',
							)
						)
					);
					?>
				</h3>
				<p class="hint-section__text hint-about__hybrid-intro">
					<?php
					echo esc_html(
						hint_pick(
							array(
								'pt' => 'O HINT 2027 oferece duas modalidades de participação, ambas com emissão de certificado, permitindo que você escolha a experiência que melhor atende às suas necessidades:',
								'en' => 'HINT 2027 offers two ways to take part, both with a certificate of attendance, so you can choose the experience that best suits your needs:',
							)
						)
					);
					?>
				</p>
				<ul class="hint-about__modes" aria-labelledby="about-hybrid-title">
					<?php foreach ( $modes as $mode ) : ?>
						<li class="hint-about__mode">
							<h4 class="hint-about__mode-title">
								<?php echo esc_html( hint_pick( $mode['title'] ) ); ?>
								<span class="hint-about__mode-note"><?php echo esc_html( hint_pick( $mode['note'] ) ); ?></span>
							</h4>
							<p class="hint-section__text"><?php echo esc_html( hint_pick( $mode['text'] ) ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="hint-section__actions hint-about__hybrid-cta">
					<a class="hint-button hint-button--solid" href="<?php echo esc_url( hint_home_url( 'registration' ) ); ?>">
						<?php
						echo esc_html(
							hint_pick(
								array(
									'pt' => 'Escolha sua modalidade e garanta sua inscrição',
									'en' => 'Choose your option and secure your place',
								)
							)
						);
						?>
					</a>
				</p>
			</div>
		</div>
	</section>
	<?php
}
