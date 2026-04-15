
// public function getAllDonationsData(Request $request)
// {
//     $export = $request->input('export', false);
//     $csv = $request->input('csv', false);
//     $excel = $request->input('excel', false);

//     $start = $request->input('start', 0);
//     $length = $request->input('length', 10);
//     $search = $export ? $request->input('search') : $request->input('search.value');
//     $status = $request->input('status');
//     $startDate = $request->input('startDate');
//     $endDate = $request->input('endDate');

//     $defaultStartDate = Carbon::now()->subDays(30)->startOfDay();
//     $defaultEndDate = Carbon::now()->endOfDay();

//     $query = Order::query()
//         ->leftJoin('order_items', 'orders.id', '=', 'order_items.order_id');

//     // 🔍 SEARCH
//     if (!empty($search)) {
//         $query->where(function ($q) use ($search) {
//             if (strtolower($search) == 'user') {
//                 $q->whereNotNull('orders.user_id');
//             } elseif (strtolower($search) == 'guest') {
//                 $q->whereNull('orders.user_id');
//             } else {
//                 $q->where('orders.fullname', 'LIKE', "%$search%")
//                     ->orWhere('orders.order_number', 'LIKE', "%$search%")
//                     ->orWhere('orders.id', 'LIKE', "%$search%")
//                     ->orWhere('orders.phone_number', 'LIKE', "%$search%")
//                     ->orWhere('orders.trans_id', 'LIKE', "%$search%")
//                     ->orWhere('orders.pay_amount', 'LIKE', "%$search%")
//                     ->orWhere('order_items.price', 'LIKE', "%$search%")
//                     ->orWhere('orders.status', 'LIKE', "%$search%")
//                     ->orWhere('orders.created_at', 'LIKE', "%$search%");
//             }
//         });
//     }

//     // 🔍 STATUS FILTER
//     if (!empty($status)) {
//         $query->where('orders.status', $status);
//     }

//     // 📅 DATE FILTER
//     if (!empty($startDate) && !empty($endDate)) {
//         $query->whereBetween('orders.created_at', [
//             Carbon::parse($startDate)->startOfDay(),
//             Carbon::parse($endDate)->endOfDay()
//         ]);
//     } elseif (!empty($startDate)) {
//         $query->whereBetween('orders.created_at', [
//             Carbon::parse($startDate)->startOfDay(),
//             Carbon::parse($startDate)->endOfDay()
//         ]);
//     } else {
//         $query->whereBetween('orders.created_at', [$defaultStartDate, $defaultEndDate]);
//     }

//     // 🔗 JOINS
//     $query
//         ->leftJoin('dataprojectandcampaigns', function ($join) {
//             $join->on('order_items.project_id', '=', 'dataprojectandcampaigns.id')
//                 ->whereIn('order_items.donation_type', ['direct', 'addtocart', 'sms', 'smartlink', 'olddonation']);
//         })
//         ->leftJoin('datasponsership', function ($join) {
//             $join->on('order_items.project_id', '=', 'datasponsership.id')
//                 ->where('order_items.donation_type', 'sponsorship');
//         })
//         ->leftJoin('datasubscription', function ($join) {
//             $join->on('order_items.project_id', '=', 'datasubscription.id')
//                 ->where('order_items.donation_type', 'subscription');
//         })
//         ->leftJoin('shared_projects', function ($join) {
//             $join->on('order_items.project_id', '=', 'shared_projects.id')
//                 ->where('order_items.donation_type', 'shared');
//         });

//     // 🧠 SELECT
//     $query->select(
//         'orders.*',
//         'orders.id as order_main_id',
//         'orders.order_number as order_invoice_number',
//         'orders.status as order_status',
//         'order_items.*',
//         DB::raw("COALESCE(dataprojectandcampaigns.name_in_english,
//             datasponsership.name_in_english,
//             datasubscription.name_in_english,
//             shared_projects.name_in_english,
//             'NA') as project_name")
//     )->orderBy('orders.id', 'desc');

//     // 🔄 RECONSTRUCT
//     $reconstructData = function ($flatItem) {
//         $order = new \stdClass();
//         $order->id = $flatItem->order_main_id;
//         $order->order_number = $flatItem->order_invoice_number;
//         $order->user_id = $flatItem->user_id;
//         $order->status = $flatItem->order_status;
//         $order->pay_amount = $flatItem->price ?? 0;
//         $order->payment_status = $flatItem->payment_status;
//         $order->payment_method = $flatItem->payment_method;
//         $order->trans_id = $flatItem->trans_id;
//         $order->fullname = $flatItem->fullname;
//         $order->email = $flatItem->email;
//         $order->phone_number = $flatItem->phone_number;
//         $order->created_at = $flatItem->created_at ? Carbon::parse($flatItem->created_at) : null;

//         $item = new \stdClass();
//         $item->id = $flatItem->id;
//         $item->order_id = $flatItem->order_id;
//         $item->price = $flatItem->price;
//         $item->donation_type = $flatItem->donation_type;
//         $item->project_name = $flatItem->project_name;

//         return ['order' => $order, 'item' => $item];
//     };

//     // 📤 EXPORT
//     if ($export) {

//         $dataExport = [];

//         foreach ($query->cursor() as $row) {
//             $entry = $reconstructData($row);

//             $order = $entry['order'];
//             $item = $entry['item'];

//             $dataExport[] = [
//                 'Status' => strtoupper($order->status),
//                 'Invoice Number' => $order->order_number,
//                 'Order ID' => $order->id,
//                 'Transaction ID' => $order->trans_id,
//                 'Name' => $order->fullname,
//                 'Mobile' => $order->phone_number,
//                 'Amount(AED)' => (float) $order->pay_amount,
//                 'Donation Type' => $item->donation_type,
//                 'Project Name' => $item->project_name,
//                 'Donator Type' => $order->user_id ? 'User' : 'Guest',
//                 'Donated on' => $order->created_at ? $order->created_at->format('Y-m-d') : null,
//             ];
//         }

//         if ($csv) {
//             $headers = array_keys($dataExport[0] ?? []);
//             $csvExport = $this->convertToCsv($dataExport, $headers);

//             return response($csvExport)
//                 ->header('Content-Type', 'text/csv')
//                 ->header('Content-Disposition', 'attachment;filename="donations.csv"');
//         }

//         return response()->json($dataExport);
//     }

//     // 📊 DATATABLE
//     $clone = clone $query;

//     $recordsFiltered = $clone->distinct('orders.id')->count('orders.id');
//     $totalRecords = OrderItem::count();

//     $filteredOrderIds = (clone $query)
//         ->select('orders.id')
//         ->distinct()
//         ->pluck('orders.id');

//     $totalDonation = Order::whereIn('id', $filteredOrderIds)->sum('pay_amount');

//     $donationItems = $query->skip($start)->take($length)->get();
//     $data = $donationItems->map($reconstructData);

//     return response()->json([
//         'data' => $data,
//         'recordsTotal' => $totalRecords,
//         'recordsFiltered' => $recordsFiltered,
//         'totalDonation' => $totalDonation,
//     ]);
// }
// public function getAllDonationsData(Request $request)
//     {
//         // We wrap the entire logic in a try-catch block.
//         // If any error occurs, we will log it and return a proper error message
//         // instead of crashing the server (HTTP 500 error).
//         try {
//             $export = $request->input('export', false);
//             $csv = $request->input('csv', false);
//             $excel = $request->input('excel', false);

//             $start = $request->input('start', 0);
//             $length = $export ? -1 : $request->input('length', 10);
//             $search = $export ? $request->input('search') : $request->input('search.value');
//             $status = $request->input('status');
//             $startDate = $request->input('startDate');
//             $endDate = $request->input('endDate');

//             $defaultStartDate = Carbon::now()->subDays(30)->startOfDay();
//             $defaultEndDate = Carbon::now()->endOfDay();

//             // --- STEP 1: BUILD THE BASE QUERY ON THE `orders` TABLE ---
//             $query = Order::query();
            

//             // Apply all search and filter conditions to the main Order query
//             if (!empty($search)) {
//                 $query->where(function ($q) use ($search) {
//                     if (strtolower($search) == 'user') {
//                         $q->whereNotNull('user_id');
//                     } elseif (strtolower($search) == 'guest') {
//                         $q->whereNull('user_id');
//                     } else {
//                         $q->where('fullname', 'LIKE', "%$search%")
//                             ->orWhere('order_number', 'LIKE', "%$search%")
//                             ->orWhere('id', 'LIKE', "%$search%")
//                             ->orWhere('phone_number', 'LIKE', "%$search%")
//                             ->orWhere('trans_id', 'LIKE', "%$search%")
//                             ->orWhere('pay_amount', 'LIKE', "%$search%")
//                             ->orWhere('status', 'LIKE', "%$search%")
//                             ->orWhere('created_at', 'LIKE', "%$search%");
//                     }
//                 });
//             }

//             if (!empty($status)) {
//                 $query->where('status', $status);
//             }

//             if (!empty($startDate)) {
//                 $startCarbon = Carbon::parse($startDate)->startOfDay();
//                 // If no end date is provided, use the end of the start date
//                 $endCarbon = !empty($endDate) ? Carbon::parse($endDate)->endOfDay() : $startCarbon->copy()->endOfDay();
//                 $query->whereBetween('created_at', [$startCarbon, $endCarbon]);
//             } else if (!$export) { // Only apply default date range if not exporting all data
//                 $query->whereBetween('created_at', [$defaultStartDate, $defaultEndDate]);
//             }

//             // --- STEP 2: CALCULATE TOTALS (BEFORE PAGINATION) ---
//             $cloneQueryForTotals = clone $query;
//             $recordsFiltered = $cloneQueryForTotals->count();
//             $totalDonation = $cloneQueryForTotals->sum('pay_amount');
//             $totalRecords = Order::count(); // Total records in the entire table

//             // --- STEP 3: FETCH THE PAGINATED ORDERS ---
//             $query->orderBy('id', 'desc');
//             if ($length != -1) {
//                 $query->skip($start)->take($length);
//             }
//             $orders = $query->get();

//             // --- STEP 4: EFFICIENTLY FETCH THE FIRST ITEM FOR EACH ORDER ON THE CURRENT PAGE ---
//             $orderIds = $orders->pluck('id');
//             $orderItemsByOrderId = collect(); // This will hold our final mapped items

//             if ($orderIds->isNotEmpty()) {
//                 // This query gets ALL items for the orders on the page, with all related project data.
//                 $allItemsForPage = OrderItem::whereIn('order_items.order_id', $orderIds)
//                     ->orderBy('order_items.id', 'asc') // Order by ID to easily find the "first" item
//                     ->leftJoin('dataprojectandcampaigns', function ($join) { $join->on('order_items.project_id', '=', 'dataprojectandcampaigns.id')->whereIn('order_items.donation_type', ['direct', 'addtocart', 'sms', 'smartlink', 'olddonation']); })
//                     ->leftJoin('gift_charity_orders', function ($join) { $join->on('order_items.order_id', '=', 'gift_charity_orders.order_id')->where('order_items.donation_type', 'giftcharity'); })
//                     ->leftJoin('dataprojectandcampaigns as giftcharity_project', function ($join) { $join->on('gift_charity_orders.donationid', '=', 'giftcharity_project.id')->where('order_items.donation_type', 'giftcharity'); })
//                     ->leftJoin('projectandcampaigns as giftcharity_category', function ($join) { $join->on('giftcharity_project.category_id', '=', 'giftcharity_category.id')->where('order_items.donation_type', 'giftcharity'); })
//                     ->leftJoin('datasponsership', function ($join) { $join->on('order_items.project_id', '=', 'datasponsership.id')->where('order_items.donation_type', 'sponsorship'); })
//                     ->leftJoin('datasubscription', function ($join) { $join->on('order_items.project_id', '=', 'datasubscription.id')->where('order_items.donation_type', 'subscription'); })
//                     ->leftJoin('user_personalized_projects', function ($join) { $join->on('order_items.project_id', '=', 'user_personalized_projects.user_project_id')->where('order_items.donation_type', 'personalized'); })
//                     ->leftJoin('personalized_projects as personalizedProject', function ($join) { $join->on('user_personalized_projects.project_id', '=', 'personalizedProject.id')->where('order_items.donation_type', 'personalized'); })
//                     ->leftJoin('projectandcampaigns as personalized_category', function ($join) { $join->on('personalizedProject.category_id', '=', 'personalized_category.id')->where('order_items.donation_type', 'personalized'); })
//                     ->leftJoin('shared_projects', function ($join) { $join->on('order_items.project_id', '=', 'shared_projects.id')->where('order_items.donation_type', 'shared'); })
//                     ->leftJoin('projectandcampaigns as project_campaign_category', function ($join) { $join->on('dataprojectandcampaigns.category_id', '=', 'project_campaign_category.id')->whereIn('order_items.donation_type', ['direct', 'addtocart', 'sms', 'smartlink', 'olddonation']); })
//                     ->leftJoin('projectandcampaigns as sponsorship_category', function ($join) { $join->on('datasponsership.category_id', '=', 'sponsorship_category.id')->where('order_items.donation_type', 'sponsorship'); })
//                     ->leftJoin('projectandcampaigns as subscription_category', function ($join) { $join->on('datasubscription.category_id', '=', 'subscription_category.id')->where('order_items.donation_type', 'subscription'); })
//                     ->leftJoin('projectandcampaigns as shared_category', function ($join) { $join->on('shared_projects.category_id', '=', 'shared_category.id')->where('order_items.donation_type', 'shared'); })
//                     ->select(
//                         'order_items.*',
//                         DB::raw("CASE WHEN order_items.donation_type IN ('direct', 'addtocart', 'sms', 'smartlink', 'olddonation') THEN COALESCE(dataprojectandcampaigns.name_in_english, 'NA') WHEN order_items.donation_type = 'sponsorship' THEN COALESCE(datasponsership.name_in_english, 'NA') WHEN order_items.donation_type = 'subscription' THEN COALESCE(datasubscription.name_in_english, 'NA') WHEN order_items.donation_type = 'personalized' THEN COALESCE(user_personalized_projects.name_in_english, 'NA') WHEN order_items.donation_type = 'shared' THEN COALESCE(shared_projects.name_in_english, 'NA') WHEN order_items.donation_type = 'giftcharity' THEN COALESCE(giftcharity_project.name_in_english, 'NA') WHEN order_items.donation_type = 'zakat' THEN 'Zakat Donation' ELSE 'NA' END as project_name"),
//                         DB::raw("CASE WHEN order_items.donation_type IN ('direct', 'addtocart', 'sms', 'smartlink', 'olddonation') THEN COALESCE(project_campaign_category.name_in_english, 'NA') WHEN order_items.donation_type = 'giftcharity' THEN COALESCE(giftcharity_category.name_in_english, 'NA') WHEN order_items.donation_type = 'sponsorship' THEN COALESCE(sponsorship_category.name_in_english, 'NA') WHEN order_items.donation_type = 'subscription' THEN COALESCE(subscription_category.name_in_english, 'NA') WHEN order_items.donation_type = 'shared' THEN COALESCE(shared_category.name_in_english, 'NA') WHEN order_items.donation_type = 'personalized' THEN COALESCE(personalized_category.name_in_english, 'NA') ELSE 'NA' END as category_name")
//                     )->get();

//                 // This simple loop creates a map of [order_id => first_item_object].
//                 // This is a reliable replacement for complex SQL subqueries.
//                 foreach ($allItemsForPage as $item) {
//                     if (!$orderItemsByOrderId->has($item->order_id)) {
//                         $orderItemsByOrderId->put($item->order_id, $item);
//                     }
//                 }
//             }

//             // --- STEP 5: COMBINE THE DATA ---
//             $data = [];
//             foreach ($orders as $order) {
//                 // Get the mapped item. It will be null if the order had no items.
//                 $item = $orderItemsByOrderId->get($order->id);

//                 // If an order has no items, create a default empty object to prevent errors.
//                 if ($item === null) {
//                     $item = (object) [
//                         'donation_type' => 'NA', 'project_name' => 'NA',
//                         'category_name' => 'NA', 'payment_type' => 'NA'
//                     ];
//                 }
//                 // The final structure matches what the frontend expects.
//                 $data[] = ['order' => $order, 'item' => $item];
//             }

//             // --- STEP 6: RETURN THE RESPONSE (EITHER FOR EXPORT OR DATATABLES) ---
//             if ($export) {
//                 $dataExport = array_map(function ($entry) {
//                     $order = $entry['order'];
//                     $item = $entry['item'];
//                     $donationTypeMap = [
//                         'direct' => 'Direct Donation (Project & Campaigns)', 'addtocart' => 'Cart Donation (Project & Campaigns)',
//                         'sms' => 'SMS Donation (Project & Campaigns)', 'smartlink' => 'Smart Link Donation (Project & Campaigns)',
//                         'olddonation' => 'Previous Collections (Project & Campaigns)', 'giftcharity' => 'Gift Charity Donation',
//                         'sponsorship' => 'Sponsorship Project Donation', 'personalized' => 'Personalized Project Donation',
//                         'shared' => 'Shared Project Donation', 'subscription' => 'Subscription Project Donation',
//                         'zakat' => 'Zakat Donation', 'NA' => 'NA'
//                     ];
//                     $amount = is_numeric($order->pay_amount) ? (float)$order->pay_amount : 0;
//                     $donationType = $donationTypeMap[$item->donation_type] ?? 'NA';

//                     return [
//                         'Status' => strtoupper($order->status), 'Invoice Number' => $order->order_number,
//                         'Order ID' => $order->id, 'Transaction ID' => $order->trans_id, 'Name' => $order->fullname,
//                         'Mobile' => $order->phone_number, 'Amount(AED)' => $amount, 'Donation Type' => $donationType,
//                         'Project Name' => $item->project_name, 'Category Name' => $item->category_name,
//                         'Donator Type' => $order->user_id ? 'User' : 'Guest', 'Payment Type' => strtoupper($item->payment_type),
//                         'Donated on' => $order->created_at->format('Y-m-d'),
//                     ];
//                 }, $data);

//                 if ($csv) {
//                     $headers = ['Status', 'Invoice Number', 'Order ID', 'Transaction ID', 'Name', 'Mobile', 'Amount(AED)', 'Donation Type', 'Project name', 'Category Name', 'Donator Type', 'Payment Type', 'Donated On'];
//                     $csvExport = $this->convertToCsv($dataExport, $headers);
//                     return response($csvExport)
//                         ->header('Content-Type', 'text/csv')
//                         ->header('Content-Disposition', 'attachment;filename="donations.csv"');
//                 } elseif ($excel) {
//                     return response()->json($dataExport);
//                 }
//             }

//             // Default response for DataTables
//             return response()->json([
//                 'data' => $data,
//                 'recordsTotal' => $totalRecords,
//                 'recordsFiltered' => $recordsFiltered,
//                 'totalDonation' => $totalDonation,
//             ]);

//         } catch (\Exception $e) {
//             // Log the detailed error for debugging
//             Log::error('Error in getAllDonationsData: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
//             // Return a user-friendly error response to the frontend
//             return response()->json([
//                 'error' => 'A server error occurred while fetching donation data.',
//                 'message' => 'Please check the application logs for details.'
//             ], 500);
//         }
//     }



https://alihsan.ae/orders/all-donations-data