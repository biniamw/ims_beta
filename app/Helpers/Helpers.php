<?php

namespace App\Helpers;

use Config;
use Illuminate\Support\Str;

class Helpers
{
  public static function appClasses()
  {

    $data = config('custom.custom');


    // default data array
    $DefaultData = [
      'myLayout' => 'vertical',
      'myTheme' => 'theme-default',
      'myStyle' => 'light',
      'myRTLSupport' => true,
      'myRTLMode' => true,
      'hasCustomizer' => true,
      'showDropdownOnHover' => true,
      'displayCustomizer' => true,
      'menuFixed' => true,
      'menuCollapsed' => false,
      'navbarFixed' => true,
      'footerFixed' => false,
      'menuFlipped' => false,
      // 'menuOffcanvas' => false,
      'customizerControls' => [
        'rtl',
        'style',
        'layoutType',
        'showDropdownOnHover',
        'layoutNavbarFixed',
        'layoutFooterFixed',
        'themes',
      ],
      //   'defaultLanguage'=>'en',
    ];

    // if any key missing of array from custom.php file it will be merge and set a default value from dataDefault array and store in data variable
    $data = array_merge($DefaultData, $data);

    // All options available in the template
    $allOptions = [
      'myLayout' => ['vertical', 'horizontal', 'blank'],
      'menuCollapsed' => [true, false],
      'hasCustomizer' => [true, false],
      'showDropdownOnHover' => [true, false],
      'displayCustomizer' => [true, false],
      'myStyle' => ['light', 'dark'],
      'myTheme' => ['theme-default', 'theme-bordered', 'theme-semi-dark'],
      'myRTLSupport' => [true, false],
      'myRTLMode' => [true, false],
      'menuFixed' => [true, false],
      'navbarFixed' => [true, false],
      'footerFixed' => [true, false],
      'menuFlipped' => [true, false],
      // 'menuOffcanvas' => [true, false],
      'customizerControls' => [],
      // 'defaultLanguage'=>array('en'=>'en','fr'=>'fr','de'=>'de','pt'=>'pt'),
    ];

    //if myLayout value empty or not match with default options in custom.php config file then set a default value
    foreach ($allOptions as $key => $value) {
      if (array_key_exists($key, $DefaultData)) {
        if (gettype($DefaultData[$key]) === gettype($data[$key])) {
          // data key should be string
          if (is_string($data[$key])) {
            // data key should not be empty
            if (isset($data[$key]) && $data[$key] !== null) {
              // data key should not be exist inside allOptions array's sub array
              if (!array_key_exists($data[$key], $value)) {
                // ensure that passed value should be match with any of allOptions array value
                $result = array_search($data[$key], $value, 'strict');
                if (empty($result) && $result !== 0) {
                  $data[$key] = $DefaultData[$key];
                }
              }
            } else {
              // if data key not set or
              $data[$key] = $DefaultData[$key];
            }
          }
        } else {
          $data[$key] = $DefaultData[$key];
        }
      }
    }
    //layout classes
    $layoutClasses = [
      'layout' => $data['myLayout'],
      'theme' => $data['myTheme'],
      'style' => $data['myStyle'],
      'rtlSupport' => $data['myRTLSupport'],
      'rtlMode' => $data['myRTLMode'],
      'textDirection' => $data['myRTLMode'],
      'menuCollapsed' => $data['menuCollapsed'],
      'hasCustomizer' => $data['hasCustomizer'],
      'showDropdownOnHover' => $data['showDropdownOnHover'],
      'displayCustomizer' => $data['displayCustomizer'],
      'menuFixed' => $data['menuFixed'],
      'navbarFixed' => $data['navbarFixed'],
      'footerFixed' => $data['footerFixed'],
      'menuFlipped' => $data['menuFlipped'],
      // 'menuOffcanvas' => $data['menuOffcanvas'],
      'customizerControls' => $data['customizerControls'],
    ];

    // sidebar Collapsed
    if ($layoutClasses['menuCollapsed'] == true) {
      $layoutClasses['menuCollapsed'] = 'layout-menu-collapsed';
    }

    // Menu Fixed
    if ($layoutClasses['menuFixed'] == true) {
      $layoutClasses['menuFixed'] = 'layout-menu-fixed';
    }

    // Navbar Fixed
    if ($layoutClasses['navbarFixed'] == true) {
      $layoutClasses['navbarFixed'] = 'layout-navbar-fixed';
    }

    // Footer Fixed
    if ($layoutClasses['footerFixed'] == true) {
      $layoutClasses['footerFixed'] = 'layout-footer-fixed';
    }

    // Menu Flipped
    if ($layoutClasses['menuFlipped'] == true) {
      $layoutClasses['menuFlipped'] = 'layout-menu-flipped';
    }

    // Menu Offcanvas
    // if ($layoutClasses['menuOffcanvas'] == true) {
    //   $layoutClasses['menuOffcanvas'] = 'layout-menu-offcanvas';
    // }

    // RTL Supported template
    if ($layoutClasses['rtlSupport'] == true) {
      $layoutClasses['rtlSupport'] = '/rtl';
    }

    // RTL Layout/Mode
    if ($layoutClasses['rtlMode'] == true) {
      $layoutClasses['rtlMode'] = 'rtl';
      $layoutClasses['textDirection'] = 'rtl';
    } else {
      $layoutClasses['rtlMode'] = 'ltr';
      $layoutClasses['textDirection'] = 'ltr';
    }

    // Show DropdownOnHover for Horizontal Menu
    if ($layoutClasses['showDropdownOnHover'] == true) {
      $layoutClasses['showDropdownOnHover'] = 'true';
    } else {
      $layoutClasses['showDropdownOnHover'] = 'false';
    }

    // To hide/show display customizer UI, not js
    if ($layoutClasses['displayCustomizer'] == true) {
      $layoutClasses['displayCustomizer'] = 'true';
    } else {
      $layoutClasses['displayCustomizer'] = 'false';
    }

    return $layoutClasses;
  }

  public static function updatePageConfig($pageConfigs)
  {
    $demo = 'custom';
    if (isset($pageConfigs)) {
      if (count($pageConfigs) > 0) {
        foreach ($pageConfigs as $config => $val) {
          Config::set('custom.' . $demo . '.' . $config, $val);
        }
      }
    }
  }

  /**
   * Convert a 24-hour time-of-day into Ethiopian civil time (the 6-hour
   * rule: the clock resets to 01:00 at 6 AM dawn and again at 6 PM dusk),
   * with a four-way Amharic period tag (English gloss in parentheses):
   *   12:00 AM - 06:00 AM -> ጠዋት (Morning / Tewat)
   *   07:00 AM - 12:00 PM -> ከሰአት (Afternoon / Keseat)
   *   01:00 PM - 04:00 PM -> ማታ (Evening / Mata)
   *   05:00 PM - 11:00 PM -> ሌሊት (Night / Lelit)
   */
  public static function ethiopianTimeOfDay(string $time24): array
  {
    [$hour, $minute] = array_pad(explode(':', $time24), 2, '0');
    $hour = (int) $hour;
    $minute = (int) $minute;

    $ethHour = ($hour - 6 + 12) % 12;
    if ($ethHour === 0) {
      $ethHour = 12;
    }

    if ($hour <= 6) {
      $label = 'ጠዋት';
      $labelEn = 'Morning';
    } elseif ($hour <= 12) {
      $label = 'ከሰአት';
      $labelEn = 'Afternoon';
    } elseif ($hour <= 16) {
      $label = 'ማታ';
      $labelEn = 'Evening';
    } else {
      $label = 'ሌሊት';
      $labelEn = 'Night';
    }

    return ['label' => $label, 'label_en' => $labelEn, 'hour' => $ethHour, 'minute' => $minute];
  }

  /**
   * Render the 12-hour clock with an Amharic ጠዋት/ከሰዓት (AM/PM) designator
   * instead of the English one, e.g. "2:30 ከሰዓት".
   */
  public static function formatAmharic12Hour(\Carbon\Carbon $carbon): string
  {
    $hour24 = (int) $carbon->format('H');
    $hour12 = $hour24 % 12;
    if ($hour12 === 0) {
      $hour12 = 12;
    }

    return sprintf('%d:%s %s', $hour12, $carbon->format('i'), $hour24 < 12 ? 'ጠዋት' : 'ከሰዓት');
  }

  /**
   * Render a booking time using the admin-configured format: 12-hour,
   * 24-hour, or "ethiopian" (Ethiopian time-of-day as the sole/primary
   * display, e.g. "6:42 ከቀኑ", with no Gregorian time shown at all).
   * For the 12-hour/24-hour formats, Ethiopian time-of-day is only
   * appended as an extra when the Booking Time setting explicitly
   * enables it. The "Show ጠዋት / ከሰዓት Labels" setting controls both that
   * Ethiopian period label AND whether the 12-hour AM/PM designator
   * itself is rendered in Amharic (ጠዋት/ከሰዓት) or English (AM/PM), e.g.
   * "2:30 ከሰዓት" vs "2:30 PM", optionally followed by "· ከሰዓት 8:30" / "· 8:30".
   */
  public static function formatBookingTime($time, string $format = '12h', bool $showEthiopian = false, bool $showPeriodLabel = true): string
  {
    if (empty($time)) {
      return '';
    }

    // Parse time-only values without timezone conversion to avoid shifting
    // times when displaying booking cards
    if (preg_match('/^\d{1,2}:\d{2}(:\d{2})?$/', $time)) {
      $carbon = \Carbon\Carbon::createFromFormat('H:i:s', strlen($time) === 5 ? $time . ':00' : $time);
    } else {
      $carbon = \Carbon\Carbon::parse($time);
    }

    if ($format === 'ethiopian') {
      $eth = self::ethiopianTimeOfDay($carbon->format('H:i'));

      return $showPeriodLabel
        ? sprintf('%d:%02d %s (%s)', $eth['hour'], $eth['minute'], $eth['label'], $eth['label_en'])
        : sprintf('%d:%02d', $eth['hour'], $eth['minute']);
    }

    if ($format === '24h') {
      $formatted = $carbon->format('H:i');
    } else {
      $formatted = $showPeriodLabel ? self::formatAmharic12Hour($carbon) : $carbon->format('g:i A');
    }

    if (!$showEthiopian) {
      return $formatted;
    }

    $eth = self::ethiopianTimeOfDay($carbon->format('H:i'));

    return $showPeriodLabel
      ? sprintf('%s · %s (%s) %d:%02d', $formatted, $eth['label'], $eth['label_en'], $eth['hour'], $eth['minute'])
      : sprintf('%s · %d:%02d', $formatted, $eth['hour'], $eth['minute']);
  }
}
