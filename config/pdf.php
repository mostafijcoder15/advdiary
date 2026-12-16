<?php

return [
  'mode'                     => '',
  'format'                   => 'A4',
  'default_font_size'        => '12',
  //'default_font'             => 'sans-serif',
  'margin_left'              => 10,
  'margin_right'             => 10,
  'margin_top'               => 10,
  'margin_bottom'            => 10,
  'margin_header'            => 0,
  'margin_footer'            => 0,
  'orientation'              => 'P',
  'title'                    => 'SHAFIQ mPDF',
  'subject'                  => '',
  'author'                   => '',
  'watermark'                => '',
  'show_watermark'           => false,
  'show_watermark_image'     => false,
  //'watermark_font'           => 'sans-serif',
  'display_mode'             => 'fullpage',
  'watermark_text_alpha'     => 0.1,
  'watermark_image_path'     => '',
  'watermark_image_alpha'    => 0.2,
  'watermark_image_size'     => 'D',
  'watermark_image_position' => 'P',
  'custom_font_dir'          => '',
  'custom_font_data'         => [],
  'auto_language_detection'  => false,
  'temp_dir'                 => rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR),
  'pdfa'                     => false,
  'pdfaauto'                 => false,
  'use_active_forms'         => false,

  'custom_font_dir'  => base_path('resources/fonts/'), // don't forget the trailing slash!
  'custom_font_data' => [
    'nikosh' => [
      'R'  => 'NikoshLightBan.ttf',
      'B'  => 'NikoshLightBan.ttf',
      'I'  => 'NikoshLightBan.ttf',
      'BI'  => 'NikoshLightBan.ttf',
      'useOTL' => 0xFF,
      'useKashida' => 75,
    ],
    'solaimanlipi' => [
      'R'  => 'SolaimanLipi_20-04-07.ttf',    // regular font
      'B'  => 'SolaimanLipi_20-04-07.ttf',       // optional: bold font
      'I'  => 'SolaimanLipi_20-04-07.ttf',     // optional: italic font
      'BI' => 'SolaimanLipi_20-04-07.ttf', // optional: bold-italic font
      'useOTL' => 0xFF,
      'useKashida' => 75,
    ],
    'Roboto' => [
      'R'  => 'Roboto-Regular.ttf',    // regular font
      'B'  => 'Roboto-Bold.ttf',       // optional: bold font
      'I'  => 'Roboto-Italic.ttf',     // optional: italic font
      'BI' => 'Roboto-BoldItalic.ttf', // optional: bold-italic font
    ]
    ],
    'default_font' => 'solaimanlipi', // Optional but helpful
];
