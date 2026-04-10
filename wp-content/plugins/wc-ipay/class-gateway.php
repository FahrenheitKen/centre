<?php

class WC_Ipay_Gateway extends WC_Payment_Gateway
{
    /**
     * Gateway instructions that will be added to the thank you page and emails.
     *
     * @var string
     */
    public $instructions;

    /**
     * Merchant Name
     * 
     * @var string
     */
    public $mer;

    /**
     * Vendor Id
     * 
     * @var string
     */
    public $vid;

    /**
     * Country in which Merchnat is operating in
     * 
     * @var string
     */
    public $merchant_country;

    /**
     * Hash Key / Security Key 
     * 
     * @var string
     */
    public $hsh;

    /**
     * Mode (Test or Live) 
     * 
     * @var string
     */
    public $live;

    /**
     * Autopay setting for silent callbacks
     * 
     * @var string
     */
    public $autopay;

    /**
     * Callback Url
     * 
     * @var string
     */
    public $callback_url;

    /**
     * Checkout options (Redirect or IFRAME)
     * 
     * @var string
     */
    public $checkout_option;

    public function __construct()
    {
        $this->id = 'ipay';
        $this->icon = apply_filters('woocommerce_ipay_icon', plugins_url('channels.png', __FILE__));
        $this->has_fields = false;
        $this->method_title = __('iPay', 'ipay');
        $this->method_description = __('Allow customers to conveniently pay with iPay/eLipa payment gateway.', 'ipay');
        //$this->callback_url = $this->ipay_callback();

        // Load the settings.
        $this->init_form_fields();
        $this->init_settings();

        // Admin configs
        $this->title = $this->get_option('title');
        $this->description = $this->get_option('description');
        $this->instructions = $this->get_option('instructions', $this->description);
        $this->mer = $this->get_option('mer');
        $this->vid = $this->get_option('vid');
        $this->merchant_country = $this->get_option('merchant_country');
        $this->hsh = $this->get_option('hsh');
        $this->live = $this->get_option('live');
        $this->autopay = $this->get_option('autopay');
        $this->checkout_option = $this->get_option('checkout_option');

        // Actions
        add_action('woocommerce_update_options_payment_gateways_' . $this->id, array($this, 'process_admin_options'));
        add_action('woocommerce_api_' . $this->id . '_callback', array($this, 'callback_handler'));
        add_action('woocommerce_receipt_ipay', array($this, 'receipt_page'));
    }

    public function init_form_fields()
    {
        $this->form_fields = array(
            'enabled' => array(
                'title' => __('Enable/Disable', 'ipay'),
                'type' => 'checkbox',
                'label' => __('Enable iPay Payments Gateway', 'ipay'),
                'default' => 'yes',
            ),
            'title' => array(
                'title' => __('Title', 'ipay'),
                'type' => 'text',
                'description' => __('This controls the title which the user sees during checkout.', 'ipay'),
                'default' => __('iPay', 'ipay'),
                'desc_tip' => true,
            ),
            'merchant_country' => array(
                'title' => __('Merchant Country', 'ipay'),
                'type' => 'select',
                'description' => __('The location of eLipa or iPay you assigned up to as a merchant.', 'ipay'),
                'default' => __('Select Country', 'ipay'),
                'options' => array(
                    'ke' => 'Kenya',
                    'tz' => 'Tanzania',
                    'tg' => 'Togo',
                    'ug' => 'Uganda',
                ),
                'desc_tip' => true,
            ),
            'description' => array(
                'title' => __('Description', 'ipay'),
                'type' => 'textarea',
                'description' => __('Payment method description that the customer will see on your checkout.', 'ipay'),
                'default' => __('Pay with Mobile Money or Card Online.', 'ipay'),
                'desc_tip' => true,
            ),
            'instructions' => array(
                'title' => __('Instructions', 'ipay'),
                'type' => 'textarea',
                'description' => __('Instructions that will be added to the thank you page and emails.', 'ipay'),
                'default' => __('Pay with Mobile Money or Card Online.', 'ipay'),
                'desc_tip' => true,
            ),
            'mer' => array(
                'title' => __('Merchant Name', 'ipay'),
                'description' => __('Company name', 'ipay'),
                'type' => 'text',
                'default' => __('Company Name', 'ipay'),
                'desc_tip' => false,
            ),
            'vid' => array(
                'title' => __('Vendor ID', 'ipay'),
                'type' => 'text',
                'description' => __('Vendor ID as assigned by iPay. SET IN LOWER CASE.', 'ipay'),
                'default' => __('demo', 'ipay'),
                'desc_tip' => false,
            ),
            'hsh' => array(
                'title' => __('Security Key', 'ipay'),
                'type' => 'password',
                'description' => __('Security key assigned by iPay', 'ipay'),
                'default' => __('demo', 'ipay'),
                'desc_tip' => false,
            ),
            'live' => array(
                'title' => __('Live/Demo', 'ipay'),
                'type' => 'checkbox',
                'label' => __('Make iPay live', 'ipay'),
                'default' => 'no',
            ),
            'autopay' => array(
                'title' => __('Autopay', 'ipay'),
                'type' => 'checkbox',
                'label' => __('The users will not be redirected to the callback. Not a preferred option', 'ipay'),
                'default' => 'no',
            ),
            'checkout_option' => array(
                'title' => __('Checkout Option', 'ipay'),
                'type' => 'select',
                'description' => __('Choose either an iFrame or a redirect. A redirect is recommended though', 'ipay'),
                'default' => __('Select Checkout Option', 'ipay'),
                'options' => array(
                    'redirect' => 'Redirect',
                    'iframe' => 'iFrame',
                ),
                'desc_tip' => true,
            ),
        );
    }    

    public function admin_options()
    {

        echo '<h3>' . 'iPay Payments Gateway' . '</h3>';

        echo '<p>' . 'Allow customers to conveniently pay with iPay payment gateway.' . '</p>';

        echo '<table class="form-table">';

        $this->generate_settings_html();

        echo '</table>';
    }

    public function receipt_page($order_id)
    {

        echo $this->redirect_ipay($order_id);
    }

    public function redirect_ipay($order_id)
    {
        $order = wc_get_order($order_id);
        $params = [];

        $params['live'] = $this->live == 'yes' ? 1 : 0;
        $params['oid'] = $order->get_id();
        $params['inv'] = $order->get_id();


        $supported_currencies = ["KES", "TZS", "UGX", "XOF", "USD"];

        $curr = "";

        if (in_array(get_woocommerce_currency(), $supported_currencies)) {

            $curr = get_woocommerce_currency();
        } else {

            echo "Unsupported currency";
            exit();
        }

        $ttl = $order->get_total();

        if (in_array($curr, $supported_currencies) && $curr != "USD") {

            $ttl = ceil($ttl);
        }

        $params['ttl'] = $ttl;
        $params['tel'] = str_replace(array(' ', '<', '>', '&', '{', '}', '*', "+", '!', '@', '#', "$", '%', '^', '&'), "", str_replace("-", "", $order->get_billing_phone()));
        $params['eml'] = $order->get_billing_email();
        $params['vid'] = $this->vid;
        $params['curr'] = $curr;
        $params['p1'] = '';
        $params['p2'] = '';
        $params['p3'] = '';
        $params['p4'] = '';
        $params['cbk'] = get_bloginfo('url') . '/wc-api/' . $this->id . '_callback';
        $params['cst'] = '0';
        $params['crl'] = '1';

        $data_string =  implode('', array_values($params));
        $params['hsh'] = hash_hmac('sha1', $data_string, $this->hsh);
        $params['autopay'] = $this->autopay == 'yes' ? 1 : 0;
        $params['bonga'] = '1';
        $params['vooma'] = '1';

        $ipayUrl = "";
        switch ($this->merchant_country) {

            case "tz":
                $ipayUrl = "https://payments.elipa.co.tz/v3/tz";
                break;

            case "ke":
                $ipayUrl = "https://payments.ipayafrica.com/v3/ke";
                break;

            case "ug":
                $ipayUrl = "https://payments.elipa.co.ug/v3/ug";
                break;

            case "tg":
                $ipayUrl = "https://payments.elipa.tg/v1/v3/index.php/togo";
                break;

            default:
                echo "Unsupported merchant country";
                exit();
                break;
        }

        // print_r($params);
        // die;

        $url = $ipayUrl . '?' . http_build_query($params);

        switch ($this->checkout_option) {
            case 'redirect':
                header("location: $url");
                break;

            case 'iframe':
                echo '<iframe src="' . $url . '" width="100%" height="700" style="border:0" scrolling="yes"></iframe>';
                break;
        }
    }

    /**
     * Returns link to the callback class
     * Refer to WC-API for more information on using classes as callbacks
     */
    public function ipay_callback()
    {

        return WC()->api_request_url('WC_Gateway_Ipay');
    }

    /**
     * This function gets the callback values posted by iPay to the callback url
     * It updates order status and order notes
     */
    public function callback_handler()
    {
        $ipn_base = "";

        switch ($this->merchant_country) {
            case 'ke':
                $ipn_base = "https://www.ipayafrica.com/ipn";
                break;

            case 'tz':
                $ipn_base = "https://payments.elipa.co.tz/v3/tz/ipn";
                break;

            case 'ug':
                $ipn_base = "https://payments.elipa.co.ug/v3/ug/ipn";
                break;

            case 'tg':
                $ipn_base = "https://payments.elipa.tg/v1/tg/index.php/ipn/check";
                break;

            default:
                echo "Unknown country of operation";
                exit();
                break;
        }

        $val = $this->vid;
        /*
				            these values below are picked from the incoming URL and assigned to variables that we
				            will use in our security check URL
			*/
        $data = json_decode(file_get_contents('php://input'), true);

        if (!empty($_GET)) {
            $val1 = sanitize_text_field($_GET['id'] ?? '');
            $val2 = sanitize_text_field($_GET['ivm'] ?? '');
            $val3 = sanitize_text_field($_GET['qwh'] ?? '');
            $val4 = sanitize_text_field($_GET['afd'] ?? '');
            $val5 = sanitize_text_field($_GET['poi'] ?? '');
            $val6 = sanitize_text_field($_GET['uyt'] ?? '');
            $val7 = sanitize_text_field($_GET['ifd'] ?? '');
        } else if (!empty($data)) {
            $val1 = sanitize_text_field($data['id'] ?? '');
            $val2 = sanitize_text_field($data['ivm'] ?? '');
            $val3 = sanitize_text_field($data['qwh'] ?? '');
            $val4 = sanitize_text_field($data['afd'] ?? '');
            $val5 = sanitize_text_field($data['poi'] ?? '');
            $val6 = sanitize_text_field($data['uyt'] ?? '');
            $val7 = sanitize_text_field($data['ifd'] ?? '');
        }

        $ipnurl = $ipn_base . "?vendor=" . $val . "&id=" . $val1 . "&ivm=" . $val2 . "&qwh=" . $val3 . "&afd=" . $val4 . "&poi=" . $val5 . "&uyt=" . $val6 . "&ifd=" . $val7;

        $status = $this->curlRequest($ipnurl, 'POST');
        if ($this->live == 'no') {
            $status = 'aei7p7yrx4ae34';
        }

        $this->notifications($status, $val1);
    }

    public function notifications($status, $order_id)
    {

        $checkout_option = $this->checkout_option;

        $order = wc_get_order($order_id);

        //Failed
        if ($status == "fe2707etr5s4wq") {
            $order->update_status('failed', 'The attempted payment FAILED - iPay.<br>', 'woocommerce');
            wp_die("iPay payment failed. Check out the email sent to you from iPay for the reason of failure of order $order_id.");
        }

        // Successful
        else if ($status == "aei7p7yrx4ae34") {
            $order->update_status('completed', 'The order was SUCCESSFULLY processed by iPay.<br>', 'woocommerce');
            $order->reduce_order_stock();
            $success_page = $this->get_return_url($order);

            switch ($checkout_option) {
                case 'redirect':
                    wp_redirect($success_page);
                    break;

                case 'iframe':
?>
                    <script type="text/javascript">
                        window.top.location.href = "<?php echo $success_page; ?>";
                    </script>
<?php
                    break;
            }
        }

        // Pending
        else if ($status == "bdi6p2yy76etrs") {
            $order->update_status('pending', 'The transaction is PENDING. Tell customer to try again -iPAY', 'woocommerce');
            wp_die("The iPay payment is pending. Please try again in 5 minutes or contact the the owner of the site for assistance.");
        }

        // Used code
        else if ($status == "cr5i3pgy9867e1") {
            $order->update_status('payment-used', __('The input payment code has already been USED. Please contact customer - iPay.<br>', 'woocommerce'));
            wp_die("The iPay payment has already been used. Contact the owner of the site for further assistance.");
        }

        // Less
        else if ($status == "dtfi4p7yty45wq") {
            $order->update_status('on-hold', __('Amount paid was LESS than the required - iPay.<br>', 'woocommerce'));
            wp_die("The iPay payment received is less than the transaction amount expected. Contact the Merchant for assistance.");
        }

        // More
        else if ($status == "eq3i7p5yt7645e") {
            $order->update_status('overpaid', 'The order was overpaid but SUCCESSFULLY processed by iPay.<br>', 'woocommerce');
            $order->reduce_order_stock();
            wp_redirect($this->get_return_url($order));
        }
        die;
    }


    // Process the payment
    public function process_payment($order_id)
    {
        $order = wc_get_order($order_id);

        // Implement your payment processing logic here

        return array(
            'result' => 'success',
            'redirect' => add_query_arg(
                'order',
                $order->id,
                add_query_arg('key', $order->order_key, $order->get_checkout_payment_url(true))
            ),
        );

        // Mark the order as processed
        // $order->payment_complete();

        // // Redirect to the thank you page
        // return array(
        //     'result'   => 'success',
        //     'redirect' => $this->get_return_url($order),
        // );
    }

    private function curlRequest($url, $method, $payload = '', $header = [])
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => $header,
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }
}
