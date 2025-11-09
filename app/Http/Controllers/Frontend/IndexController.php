<?php



namespace App\Http\Controllers\Frontend;



use App;



use App\Calendar;

use App\CalendarHelper;

use App\Category;

use App\CategoryHelper;

use App\CustomersAffiliate;

use App\Duk;

use App\Product;

use App\Gift;

use App\Http\Requests\ContactRequest;

use App\MultiLang;

use App\Mail\LetterSimple;

use App\Notifications\GiftNotification;

use App\Reservation;

use App\editReservation;

use App\ReservationHelper;

use App\editReservationHelper;

use App\Tran;

use App\TranHelper;

use Beenet\Opay\OpayManager;

use Illuminate\Http\Request;

use App\Setting;

use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Log;



class IndexController extends App\Http\Controllers\Controller

{

    /**

     * @var MultiLang|null

     */

    public $multiLang = null;



    /**

     * @var CategoryHelper|null

     */

    public $categoryHelper = null;



    /**

     * @var array|null

     */

    public $data = [];



    /**

     * CategoryHelper constructor.

     *

     * @param MultiLang|null $multiLang

     */

    public function __construct(MultiLang $multiLang = null)

    {

        $this->multiLang = ($multiLang) ? $multiLang : new MultiLang();

        $this->categoryHelper = new categoryHelper($this->multiLang);

    }



    /**

     * Prepare common data for view

     *

     * @return array

     */

    private function getPageData()

    {

        $page = (isset($this->data['page'])) ? $this->data['page'] : $this->categoryHelper->getCurrent();

        if (!$page) {
            abort(404);
        }

        $this->data['page'] = $page->translate();

        $this->data['lang'] = $this->multiLang->currentLang;

        $this->data['pageLangs'] = $this->multiLang->getLangs($page, (isset($pageItem)) ? $pageItem : null);

        $this->data['mainMenu'] = $this->categoryHelper->getSubmenu(NULL, false, false, true);

        $this->data['searchPage'] = Category::find(2);

        $this->data['calendars'] = (isset($this->data['calendars'])) ? $this->data['calendars'] : false;

        $this->data['loggedCustomer'] = (\Auth::guard('customer')->check()) ? \Auth::guard('customer')->user() : NULL;

        $this->data['customerPageInPath'] = $this->categoryHelper->isCurrentCategoryInPath(103);

        

        $data = [];

        foreach ($this->data as $variableName => $variableValue) {

            $$variableName = $variableValue;

            $data[] = $variableName;

        }

        return compact($data);

    }



    /**

     * Root frontend page

     *

     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View

     */

    public function index(\Illuminate\Http\Request $request)

    {

        //Log::channel('cron')->info('testas', array('test' => 'asd'));

        if(isset($_GET['sima'])) {

            $groupsApi = (new \MailerLiteApi\MailerLite(env('MAILERLITE_API')))->groups();

            $groupId = env('MAILERLITE_GROUP_ID', 104154890);

            $subscribers = $groupsApi->getSubscribers($groupId);

            echo '<pre>';

            print_r($subscribers);

            exit;

        }

        $page = $this->categoryHelper->getCurrent();

        if (!$page) {
            return response()->view('site/pages/404', $this->getPageData(), 404);
        }

        if ($page->id == 4) {

            $pageParent = $this->categoryHelper->getCurrent(true);

            if(!empty($pageParent)) {

                $page = $pageParent;

            }

        }

        $customerHelper = new App\CustomerHelper();

        $this->data['dukPage'] = Category::find(104);

        $this->data['productPage'] = Category::find(107);

        $this->data['blogPage'] = Category::find(106);

        $this->data['customerPages'] = $customerHelper->getModuleCategories();

        //404 page

        if ($page->id == 4) {

            return response()->view('site/pages/404', $this->getPageData(), 404);

        }

        if ($page->id == 101) {

            $reservationHelper = new ReservationHelper();

            $reservationOrder = $reservationHelper->getReservationFromUrl(last($request->segments()));

            if(!$reservationOrder) {

                abort(404);

            }

            $this->data['page'] = Category::find(101);

            $this->data['reservationOrder'] = $reservationOrder;

            return view('site/reservation/canceled', $this->getPageData());

        }

        if ($page->id == 103) {

            return $this->customer();

        }

        if ($page->id == 104) {

            $this->data['duk'] = Duk::all();

            return view('site/pages/duk', $this->getPageData());

        }

        if ($page->id == 107) {

            //$this->data['product'] = Product::all();

            //return view('site/pages/product', $this->getPageData());

            return $this->product($page);

        }

        if ($page->id == 106) {

            return redirect()->away('/rezervacija/', 301);

            //return $this->blog($page);

        }

        if ($page->id == CustomersAffiliate::AFFILIATE_CATEGORY) {

            $hasAffiliateCode = (isset($_COOKIE[CustomersAffiliate::AFFILIATE_COOKIE]))?TRUE:FALSE;

            CustomersAffiliate::addAffiliateCookie();

            if($hasAffiliateCode) {

                return redirect('/');

            } else {

                return redirect('/')->with('affiliateNew', 'OK');

            }

        }

        if ($page->id == 1 || $page->id == Calendar::CATEGORY_ID) {

            $this->data['page'] = Category::find(Calendar::CATEGORY_ID);

            $calendarHelper = new CalendarHelper();

            $this->data['calendars'] = $calendarHelper->getCities();

            $calendar = $calendarHelper->getCurrent();

            if(!$calendar) {

                $calendar = $calendarHelper->getCalendarsByCity()->first();

                if($calendar->city == 4) {

                    $calendar = Calendar::find(4);

                }

            }

            $this->data['pageItem'] = $calendar;

            if(\Session::has('reservationOrder')) {

                $reservationOrder = Reservation::find(\Session::get('reservationOrder'));

                $this->data['reservationOrder'] = ($reservationOrder) ? $reservationOrder : null;

            }

            if(\Session::has('editReservationOrder')) {

                $editReservationOrder = editReservation::where(array('calendar_edit_reservation_id' => (int)\Session::get('editReservationOrder'), 'status' => 1))->first();

                

                $this->data['editReservationOrder'] = ($editReservationOrder) ? true : false;

            }

            if(\Session::has('editReservationOrderWarning')) {

                $this->data['editReservationOrderWarning'] = \Session::get('editReservationOrderWarning');

            }

            if(\Session::has('giftOrder')) {

                $giftOrder = Gift::find(\Session::get('giftOrder'));

                $this->data['giftOrder'] = ($giftOrder) ? $giftOrder : null;

            }

            $calendarHelper = new CalendarHelper(null);

            $calendarHelper->setSelectedData($request);

            $this->data['calendarMonths'] = $calendarHelper->getCalendarMonths();

            $this->data['calendarDays'] = $calendarHelper->getCalendarDays();

            $this->data['calendarTimes'] = $calendarHelper->getCalendarTimes($calendar->id);

            $this->data['calendarWeekdays'] = Calendar::WEEKDAYS_NAMES;

            $this->data['selectedData'] = $calendarHelper->getSelectedDataInfo();

            $this->data['calendarNextMonthName'] = $calendarHelper->getCalendarNextMonthName();

            $this->data['text_check_other_spaces'] = Setting::where('key', 'text_check_other_spaces')->first()['body'];



            // Other rooms in the same city

            $this->data['otherCalendars'] = array();

            $city_id = $calendar->city;

            $calendarsByCities = Calendar::where('city', $city_id)->get();

            

            foreach ($calendarsByCities as $calendarByCity) {

                if ($calendar->id == $calendarByCity->id) continue;

                

                $this->data['otherCalendars'][] = array(

                    'calendar_id' => $calendarByCity->id,

                    'city_id' => $city_id,

                    'name' => $calendarByCity->name,

                    'times' => $calendarHelper->getCalendarTimes($calendarByCity->id)

                );

            }

            

            // Players fee

            $playerMsg = Setting::where('key', 'PlayerFeeMessage')->first();

            $playerCount = ($calendar->id == 11)?25:15;

            $this->data['playersFee'] = str_replace(

                ['%price%', '%players%'],

                [($calendar)?$calendar->players_fee:0, $playerCount],

                ($playerMsg)?$playerMsg->body:''

            );



            $this->data['extra_text'] = $calendar->extra_text;

            



            $viewTemplate = ($request->input('ajax')==1)?'site/calendars/view':'site/calendars/index';

            return response()->view($viewTemplate, $this->getPageData());

        }

        return view('site/pages/index', $this->getPageData());

    }



    /**

     * Send contacts email

     *

     * @param ContactRequest $request

     *

     * @return \Illuminate\Http\RedirectResponse

     */

    public function contact(ContactRequest $request)

    {



        //trans('db.email')

        \Mail::to('info@beenet.lt')->send(new LetterSimple('KontaktÅ³ forma', 'emails.contact', [

            'name' => $request->input('name'),

            'email' => $request->input('email'),

            'body' => $request->input('message')

        ]));

        return redirect()->back()->with('contactMessage', 'OK');

    }



    protected function customer() {

        $customerHelper = new App\CustomerHelper();

        $this->data['page'] = $customerHelper->getModuleCurrent();

        $logged = \Auth::guard('customer')->check();

        $customer = \Auth::guard('customer')->user();

        if($this->data['page']->category_id == 'register') {

            return view('site/customers/pages/register', $this->getPageData());

        } elseif ($this->data['page']->category_id == 'reset') {

            $this->data['reset_token'] = \Request::input('token');

            $this->data['email'] = \Request::input('email');

            $user = App\Customer::where('email', \Request::input('email'))->first();

            if ($user) {

                if (!\Illuminate\Support\Facades\Password::broker('customers')->tokenExists($user, $this->data['reset_token'])) {

                    $this->data['error'] = 'Neteisinga nuoroda';

                }

            } else {

                $this->data['error'] = 'Neteisinga nuoroda';

            }

            return view('site/customers/reset', $this->getPageData());

        } else if($this->data['page']->category_id == 'forgot') {

            return view('site/customers/forgot', $this->getPageData());

        } else if($this->data['page']->category_id == 'logout') {

            \Auth::guard('customer')->logout();

            return redirect('/');

        } else if($this->data['page']->category_id == 'reservations' && $logged) {

            return view('site/customers/reservations', $this->getPageData());

        } else if($this->data['page']->category_id == 'affiliate' && $logged) {

            return view('site/customers/affiliate', $this->getPageData());

        } else if($this->data['page']->category_id == 'affiliate_money' && $logged) {

            if(!$customer->activeAffiliate) {

                return redirect($this->data['customerPages']['affiliate']->category_link);

            }

            return view('site/customers/affiliateMoney', $this->getPageData());

        } else if($this->data['page']->category_id == 'affiliate_reservations' && $logged) {

            if(!$customer->activeAffiliate) {

                return redirect($this->data['customerPages']['affiliate']->category_link);

            }

            return view('site/customers/affiliateReservations', $this->getPageData());

        } elseif($logged) {

            $this->data['item'] = $customer;

            $this->data['updatePassword'] = true;

            return view('site/customers/profile', $this->getPageData());

        }

        return view('site/customers/pages/index', $this->getPageData());

    }



    /**

     * Blog page

     *

     * @param null $page

     *

     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View

     */

    protected function blog($page = null)

    {

        $blogHelperPlugin = new App\BlogHelper();

        $item = $blogHelperPlugin->getCurrent();

        //if current is blog

        if ($item) {

            $item = $item->translate();

            $this->data['pageItem'] = $item;

            return view('site/blog/view', $this->getPageData());

        }

        if (App\Blog::siteCategoryId() == $page->id) {

            $items = App\Blog::orderby('data', 'DESC')->paginate(9);

        } else {

            $items = App\Blog::where('category_id', $page->id)->orderby('data', 'DESC')->paginate(9);

        }

        $this->data['items'] = $items;

        return view('site/blog/index', $this->getPageData());

    }



    /**

     * Product page

     *

     * @param null $page

     *

     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View

     */

    protected function Product($page = null)

    {

        $productHelperPlugin = new App\ProductHelper();

        $item = $productHelperPlugin->getCurrent();

        //if current is product

        if ($item) {

            $item = $item->translate();

            $this->data['pageItem'] = $item;

            return view('site/product/view', $this->getPageData());

        }

        if (App\Product::siteCategoryId() == $page->id) {

            $items = Product::all();

        } else {

            $items = App\Product::where('category_id', $page->id)->orderby('data', 'DESC')->paginate(9);

        }

        $this->data['items'] = $items;

        return view('site/product/index', $this->getPageData());

    }

    

    //Edit reservation

    private function getEditReservationPageData($token, $reservation)

    {

        $page = (isset($this->data['page'])) ? $this->data['page'] : $this->categoryHelper->getCurrent();

        $this->data['page'] = $page->translate();

        $this->data['lang'] = $this->multiLang->currentLang;

        $this->data['pageLangs'] = $this->multiLang->getLangs($page, (isset($pageItem)) ? $pageItem : null);

        $this->data['mainMenu'] = $this->categoryHelper->getSubmenu(NULL, false, false, true);

        $this->data['searchPage'] = Category::find(2);

        $this->data['calendars'] = (isset($this->data['calendars'])) ? $this->data['calendars'] : false;

        $this->data['loggedCustomer'] = (\Auth::guard('customer')->check()) ? \Auth::guard('customer')->user() : NULL;

        $this->data['customerPageInPath'] = $this->categoryHelper->isCurrentCategoryInPath(103);

        

        $this->data['page']['name'] = 'Rezervacija ' . $reservation->id;

        $this->data['page']['slug'] = 'uzsakymas/redagavimas/' . $token;

        

        $productController = new ProductController();

        $this->data['products'] = $productController->showEditReservationCategories($reservation);

        

        $data = [];

        foreach ($this->data as $variableName => $variableValue) {

            $$variableName = $variableValue;

            $data[] = $variableName;

        }

        

        return compact($data);

    }

    

    protected function editReservation($reservation_id, $token) {

        $reservation_info = Reservation::where('editToken', $token)->where('id', $reservation_id)->first();

        

        if ($reservation_info) {

            if ($reservation_info->data < date('Y-m-d')) {

                return redirect(action('Frontend\IndexController@index'))->with('editReservationOrderWarning', 'Å½aidimas jau Ä¯vykÄ™s, todÄ—l jo pildyti negalite!');

            } else if ($reservation_info->data == date('Y-m-d')) {

                return redirect(action('Frontend\IndexController@index'))->with('editReservationOrderWarning', 'DÄ—l rezervacijos papildymo tÄ… paÄiÄ… dienÄ… praÅ¡ome susisiekti nurodytais kontaktais.');

            }

            

            $customerHelper = new App\CustomerHelper();

            $this->data['dukPage'] = Category::find(104);

            $this->data['productPage'] = Category::find(107);

            $this->data['blogPage'] = Category::find(106);

            $this->data['customerPages'] = $customerHelper->getModuleCategories();

            

            $this->data['info'] = $reservation_info;

            

            switch ($reservation_info['pizaTime']) {

                case 'start': $this->data['info']['pizzaTime'] = 'Å½aidimo pradÅ¾ioje'; break;

                case 'mid': $this->data['info']['pizzaTime'] = 'Å½aidimo viduryje'; break;

                case 'end': $this->data['info']['pizzaTime'] = 'Å½aidimo pabaigoje'; break;

                default: $this->data['info']['pizzaTime'] = false;

            }

            

            $ProductController = new ProductController();

            $reservation_products = $ProductController->getReservationProducts($reservation_info['id']);

            

            $this->data['info']['products'] = $reservation_products;

            

            $prodPriceAll = 0;

            

            foreach ($reservation_products as $product) {

                $prodPriceAll += $product['price'];

            }

            

            $prodPriceFee = $ProductController->getReservationAdminFee($reservation_info);

            

            $CalendarHelper = new CalendarHelper();

            

            $this->data['info']['adminFee'] = number_format($prodPriceFee, 2);

            $this->data['info']['celebrationType'] = isset(Reservation::CELEBRATION_TYPES[$reservation_info['celebration_type']]) ? Reservation::CELEBRATION_TYPES[$reservation_info['celebration_type']] : '';

            $this->data['info']['reservationPlace'] = $CalendarHelper->getCityFromCalendarId($reservation_info['calendar_id']);

            $this->data['info']['celebrationPrice'] = ($reservation_info['total'] - (float)preg_replace("/[^0-9.]/", "", $reservation_info['gamePrice'])) - $prodPriceFee;

            

            $productHelperPlugin = new App\ProductHelper();

            

            //var_dump($productHelperPlugin->getAvailablePizzaTimes($reservation_info));

            

            return view('site/reservation/editReservation', $this->getEditReservationPageData($token, $reservation_info));

        } else {

            return redirect(action('Frontend\IndexController@index'))->with('editReservationOrderWarning', 'Nuoroda negalioja');

        }

    }

}



/*

    Å¡ventÄ—s tipas           - celebrationType

    rezervacijos erdvÄ—      - reservationPlace

    produktÅ³ kaina          - celebrationPrice

    administravimo mokestis - adminFee

*/