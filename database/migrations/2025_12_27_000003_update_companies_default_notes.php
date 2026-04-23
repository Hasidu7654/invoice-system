<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaultNotes = "Turnaround time<br>
• Project will be delivered within 15 working days after quote acceptance, deposit paid and All content details provided.<br>
• Initial Design Release end of each milestone<br>
Click Here for online Payment<br>
Disclaimer: The dates in the above are estimates based on our experience with similar website development projects. While we strive to accurately estimate project timelines in every proposal, we reserve the right to move delivery dates in response to unforeseen delays or changes to project requirements.<br>
Note: Above prices are exclusive of Local Tax<br>
Estimate Only<br>
This document is an estimate only and does not represent a binding agreement between the Client and the Zelicade.com. A contract can be provided upon client’s request.<br>
Maintenance<br>
Maintenance (After 1st 2 months): $20/month (includes plugin & system updates, minor fixes, content edits). This estimate covers design and construction of the website through the launch phase. It does not include ongoing maintenance of the website. The Zelicade provide ongoing website maintenance as a value-added service.<br>
Additional Cost Allowances<br>
Additional services or alterations outside the scope of the contract will be quoted as needed at a hourly rate. The Zelicade may also provide estimates for the following additional services if they are required for completion of the project.<br>
• Recurring fees for website hosting, SSL Certificate.<br>
• Purchase of VPS or Dedicated Server facility.<br>
• Purchase of specific photography.<br>
TERMS AND CONDITIONS:<br>
• Payments - This quotation is subject to mutually acceptable terms and conditions and payment of the total price 50% upfront and 50% upon completion of development except Domain and hosting fees.<br>
• Validity - The quotation is valid for a period of 30 days from the date stated above.<br>
Hope that the above offer meets with your requirements and await a favorable response. Please do not hesitate to contact undersign for further clarifications/inquiries.";

        DB::table('companies')->update(['default_notes' => $defaultNotes]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No automated reversal for data updates usually, as we don't know the previous state.
        // But we could set it back to null if desired.
        // DB::table('companies')->update(['default_notes' => null]);
    }
};
