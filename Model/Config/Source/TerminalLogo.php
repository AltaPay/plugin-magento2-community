<?php
/**
 * Altapay Module for Magento 2.x.
 *
 * Copyright © 2018 Altapay. All rights reserved.
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace SDM\Altapay\Model\Config\Source;

class TerminalLogo
{
    /**
     * Logos keyed by image file name. Card logos have the gateway's 'scheme_code', in priority order.
     */
    private const LOGOS = [
        'amex'                 => ['label' => 'Amex', 'scheme_code' => 'AMERICAN EXPRESS'],
        'dankort'              => ['label' => 'Dankort', 'scheme_code' => 'DANKORT'],
        'jcb'                  => ['label' => 'JCB', 'scheme_code' => 'JCB'],
        'maestro'              => ['label' => 'Maestro', 'scheme_code' => 'MAESTRO'],
        'mastercard'           => ['label' => 'Mastercard', 'scheme_code' => 'MASTERCARD'],
        'visa'                 => ['label' => 'Visa', 'scheme_code' => 'VISA'],
        'visa_electron'        => ['label' => 'Visa Electron', 'scheme_code' => 'VISA ELECTRON'],
        'diners_club'          => ['label' => 'Diners', 'scheme_code' => 'DINERS'],
        'discover'             => ['label' => 'Discover', 'scheme_code' => 'DISCOVER'],
        'carte_bancaires'      => ['label' => 'Carte Bancaires', 'scheme_code' => 'CB'],
        'unionpay'             => ['label' => 'UnionPay', 'scheme_code' => 'UNIONPAY'],
        'bankaxept'            => ['label' => 'BankAxept', 'scheme_code' => 'BANKAXEPT'],
        // The card scheme has its own key, the Bancontact payment method is 'bancontact'.
        'bancontact_card'      => ['label' => 'Bancontact Card', 'scheme_code' => 'BANCONTACT'],
        'apple_pay'            => ['label' => 'ApplePay'],
        'bancontact'           => ['label' => 'Bancontact'],
        'bank'                 => ['label' => 'OpenBanking'],
        'creditcard'           => ['label' => 'CreditCard'],
        'creditcard_wallet'    => ['label' => 'Credit Card Wallet'],
        'dnb'                  => ['label' => 'Dnb'],
        'e_payment'            => ['label' => 'E-Payment'],
        'elv_giropay'          => ['label' => 'Elv Giropay'],
        'giftcard'             => ['label' => 'Gift Card'],
        'google_pay'           => ['label' => 'GooglePay'],
        'ideal'                => ['label' => 'iDeal'],
        'invoice'              => ['label' => 'Invoice'],
        'klarna_pink'          => ['label' => 'Klarna'],
        'klarna'               => ['label' => 'Klarna - Black'],
        'mobilepay'            => ['label' => 'MobilePay'],
        'mobilepay_horizontal' => ['label' => 'MobilePay - Horizontal'],
        'paypal'               => ['label' => 'PayPal'],
        'przelewy24'           => ['label' => 'Przelewy24'],
        'seb'                  => ['label' => 'SEB'],
        'sepa'                 => ['label' => 'Sepa'],
        'swish'                => ['label' => 'SwishSweden'],
        'swish_horizontal'     => ['label' => 'Swish - Horizontal'],
        'trustly'              => ['label' => 'Trustly'],
        'twint'                => ['label' => 'Twint'],
        'viabill'              => ['label' => 'ViaBill'],
        'vipps'                => ['label' => 'Vipps'],
        'wero'                 => ['label' => 'Wero'],
    ];

    /**
     * Return array of options as value-label pairs
     *
     * @return array Format: array(array('value' => '<value>', 'label' => '<label>'), ...)
     */
    public function toOptionArray()
    {
        return $this->toArray();
    }

    /**
     * Get options in "key-value" format
     *
     * @return array
     */
    public function toArray()
    {
        $labels = array_map(static function ($logo) {
            return $logo['label'];
        }, self::LOGOS);
        natcasesort($labels);

        $terminalsLogosWithLabel = [['value' => '', 'label' => '-- Select --']];

        foreach ($labels as $key => $label) {
            $terminalsLogosWithLabel[] = ['value' => $key, 'label' => $label];
        }

        return $terminalsLogosWithLabel;
    }

    /**
     * The card logos matching the terminal's schemes, or the first six if there are none.
     *
     * @param array $schemeCodes
     * @return string[] Logo keys
     */
    public static function getKeysForSchemes(array $schemeCodes)
    {
        $schemeCodes = array_map(static function ($code) {
            return strtoupper(trim((string)$code));
        }, $schemeCodes);

        $cardLogos = array_filter(self::LOGOS, static function ($logo) {
            return isset($logo['scheme_code']);
        });
        $matches   = array_filter($cardLogos, static function ($logo) use ($schemeCodes) {
            return in_array($logo['scheme_code'], $schemeCodes, true);
        });

        return array_keys($matches ?: array_slice($cardLogos, 0, 6, true));
    }
}
