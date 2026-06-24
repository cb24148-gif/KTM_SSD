<?php

namespace App\Http\Controllers\Shared\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Admin\SystemSetting;
use Illuminate\Http\Request;

class SystemConfigController extends Controller
{
    public function invoice()
    {
        $settings = SystemSetting::group('invoice');
        return view('shared.admin.config.invoice', compact('settings'));
    }

    public function saveInvoice(Request $request)
    {
        $request->validate([
            'invoice_prefix'    => 'required|string|max:20',
            'invoice_padding'   => 'required|integer|min:1|max:10',
            'invoice_start'     => 'required|integer|min:1',
            'do_prefix'         => 'required|string|max:20',
        ]);

        SystemSetting::saveGroup('invoice', [
            'invoice_prefix'    => $request->invoice_prefix,
            'invoice_padding'   => $request->invoice_padding,
            'invoice_start'     => $request->invoice_start,
            'invoice_year_reset'=> $request->invoice_year_reset ? '1' : '0',
            'do_prefix'         => $request->do_prefix,
        ]);

        return back()->with('success', 'Invoice numbering settings saved.');
    }

    public function company()
    {
        $settings = SystemSetting::group('company');
        return view('shared.admin.config.company', compact('settings'));
    }

    public function saveCompany(Request $request)
    {
        $request->validate([
            'company_name'  => 'required|string|max:200',
            'company_email' => 'required|email',
        ]);

        SystemSetting::saveGroup('company', $request->only([
            'company_name','company_address','company_phone',
            'company_email','company_reg_no','company_website',
        ]));

        return back()->with('success', 'Company information saved.');
    }

    public function tax()
    {
        $settings = SystemSetting::group('tax');
        return view('shared.admin.config.tax', compact('settings'));
    }

    public function saveTax(Request $request)
    {
        $request->validate([
            'tax_name'        => 'required|string|max:20',
            'tax_rate'        => 'required|numeric|min:0|max:100',
            'currency_code'   => 'required|string|max:10',
            'currency_symbol' => 'required|string|max:5',
        ]);

        SystemSetting::saveGroup('tax', array_merge(
            $request->only(['tax_name','tax_rate','currency_code','currency_symbol','currency_position']),
            ['tax_enabled' => $request->tax_enabled ? '1' : '0']
        ));

        return back()->with('success', 'Tax and currency settings saved.');
    }

    public function email()
    {
        $settings = SystemSetting::group('email');
        return view('shared.admin.config.email', compact('settings'));
    }

    public function saveEmail(Request $request)
    {
        $request->validate([
            'email_sender_name'    => 'required|string|max:100',
            'email_sender_address' => 'required|email',
        ]);

        SystemSetting::saveGroup('email', $request->only([
            'email_sender_name','email_sender_address',
            'email_do_submitted','email_inv_submitted','email_inv_approved',
        ]));

        return back()->with('success', 'Email templates saved.');
    }

    public function integrations()
    {
        $settings = SystemSetting::group('integration');
        return view('shared.admin.config.integrations', compact('settings'));
    }

    public function saveIntegrations(Request $request)
    {
        $request->validate([
            'smtp_port'   => 'nullable|integer',
            'oracle_port' => 'nullable|integer',
        ]);

        SystemSetting::saveGroup('integration', $request->only([
            'smtp_host','smtp_port','smtp_username','smtp_password','smtp_encryption',
            'oracle_host','oracle_port','oracle_service','oracle_username',
        ]));

        return back()->with('success', 'Integration settings saved.');
    }
}
