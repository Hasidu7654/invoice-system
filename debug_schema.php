<?php
$clientColumns = \Illuminate\Support\Facades\Schema::getColumnListing('clients');
echo "Client Columns: " . implode(', ', $clientColumns) . "\n\n";

$sub = \App\Models\Subscription::first();
if ($sub) {
    echo "Subscription Keys:\n";
    print_r(array_keys($sub->data));
} else {
    echo "No subscriptions found.\n";
}
