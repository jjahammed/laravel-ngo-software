{{-- NGO / Samity Management System Sidebar --}}
<li>
    <a href="{{ route('ngo.dashboard') }}" class="wave-effect">
        <i class="fas fa-chart-pie"></i>NGO ড্যাশবোর্ড
    </a>
</li>

<li>
    <a href="#ngoBranchMember" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-code-branch"></i>শাখা ও সদস্য
    </a>
    <ul class="collapse list-unstyled" id="ngoBranchMember" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.branches.index') }}"><span><i class="fas fa-angle-double-right"></i>শাখা ব্যবস্থাপনা</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.members.index') }}"><span><i class="fas fa-angle-double-right"></i>সদস্য তালিকা</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.members.create') }}"><span><i class="fas fa-angle-double-right"></i>নতুন সদস্য ভর্তি</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoSavings" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-piggy-bank"></i>সঞ্চয় ব্যবস্থাপনা
    </a>
    <ul class="collapse list-unstyled" id="ngoSavings" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.savings.index') }}"><span><i class="fas fa-angle-double-right"></i>সাধারণ সঞ্চয়</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.savings.dps.index') }}"><span><i class="fas fa-angle-double-right"></i>ডিপিএস (DPS)</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.savings.fdr.index') }}"><span><i class="fas fa-angle-double-right"></i>এফডিআর (FDR)</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.savings.fdr.create') }}"><span><i class="fas fa-angle-double-right"></i>নতুন FDR খুলুন</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoLoans" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-hand-holding-usd"></i>ঋণ ব্যবস্থাপনা
    </a>
    <ul class="collapse list-unstyled" id="ngoLoans" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.loans.apply') }}"><span><i class="fas fa-angle-double-right"></i>নতুন ঋণ আবেদন</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.loans.applications') }}"><span><i class="fas fa-angle-double-right"></i>সকল আবেদন</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.loans.index') }}"><span><i class="fas fa-angle-double-right"></i>সক্রিয় ঋণ</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.loans.defaulters') }}"><span><i class="fas fa-angle-double-right"></i>ডিফল্টার তালিকা</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoAccounting" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-calculator"></i>একাউন্টিং
    </a>
    <ul class="collapse list-unstyled" id="ngoAccounting" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.accounting.chart') }}"><span><i class="fas fa-angle-double-right"></i>চার্ট অফ একাউন্টস</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.accounting.vouchers') }}"><span><i class="fas fa-angle-double-right"></i>ভাউচার এন্ট্রি</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.accounting.bank_accounts') }}"><span><i class="fas fa-angle-double-right"></i>ব্যাংক একাউন্ট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.accounting.fund_transfers') }}"><span><i class="fas fa-angle-double-right"></i>ফান্ড ট্রান্সফার</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoCollection" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-clipboard-list"></i>মাঠ কালেকশন
    </a>
    <ul class="collapse list-unstyled" id="ngoCollection" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.collection.centers') }}"><span><i class="fas fa-angle-double-right"></i>কেন্দ্র/এরিয়া</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.collection.sheets') }}"><span><i class="fas fa-angle-double-right"></i>কালেকশন শিট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.collection.sheet.create') }}"><span><i class="fas fa-angle-double-right"></i>নতুন শিট তৈরি</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoReports" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-chart-bar"></i>রিপোর্ট
    </a>
    <ul class="collapse list-unstyled" id="ngoReports" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.reports.hub') }}"><span><i class="fas fa-angle-double-right"></i>রিপোর্ট হাব</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.collection') }}"><span><i class="fas fa-angle-double-right"></i>কালেকশন রিপোর্ট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.defaulters') }}"><span><i class="fas fa-angle-double-right"></i>ডিফল্টার তালিকা</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.member_statement') }}"><span><i class="fas fa-angle-double-right"></i>সদস্য স্টেটমেন্ট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.cash_book') }}"><span><i class="fas fa-angle-double-right"></i>ক্যাশ বুক</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.trial_balance') }}"><span><i class="fas fa-angle-double-right"></i>ট্রায়াল ব্যালেন্স</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.income_expense') }}"><span><i class="fas fa-angle-double-right"></i>আয়-ব্যয় স্টেটমেন্ট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.balance_sheet') }}"><span><i class="fas fa-angle-double-right"></i>ব্যালেন্স শিট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.reports.branch_performance') }}"><span><i class="fas fa-angle-double-right"></i>ব্রাঞ্চ পারফরম্যান্স</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoEmployeeMgmt" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-user-cog"></i>কর্মচারী ব্যবস্থাপনা
    </a>
    <ul class="collapse list-unstyled" id="ngoEmployeeMgmt" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.hr.location.map') }}"><span><i class="fas fa-angle-double-right"></i>লাইভ ম্যাপ ট্র্যাকিং</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.hr.location.index') }}"><span><i class="fas fa-angle-double-right"></i>GPS ট্র্যাকিং</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.hr.location.checkin_page') }}"><span><i class="fas fa-angle-double-right"></i>লাইভ চেক-ইন</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.hr.attendance.list') }}"><span><i class="fas fa-angle-double-right"></i>উপস্থিতি তালিকা</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.tasks.index') }}"><span><i class="fas fa-angle-double-right"></i>টাস্ক</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoCustomerService" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-headset"></i>কাস্টমার সেবা
    </a>
    <ul class="collapse list-unstyled" id="ngoCustomerService" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.complaints.index') }}"><span><i class="fas fa-angle-double-right"></i>অভিযোগ/সাপোর্ট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.statement_requests.index') }}"><span><i class="fas fa-angle-double-right"></i>স্টেটমেন্ট অনুরোধ</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.documents.index') }}"><span><i class="fas fa-angle-double-right"></i>ডকুমেন্ট</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoCommunication" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-comments"></i>যোগাযোগ
    </a>
    <ul class="collapse list-unstyled" id="ngoCommunication" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.communication.sms_history') }}"><span><i class="fas fa-angle-double-right"></i>SMS ইতিহাস</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.communication.email_history') }}"><span><i class="fas fa-angle-double-right"></i>Email ইতিহাস</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="{{ route('ngo.notices.index') }}" class="wave-effect">
        <i class="fas fa-bullhorn"></i>অভ্যন্তরীণ নোটিশ
    </a>
</li>

<li>
    <a href="{{ route('ngo.cash_close.index') }}" class="wave-effect">
        <i class="fas fa-cash-register"></i>ক্যাশ ক্লোজ
    </a>
</li>

<li>
    <a href="#ngoHr" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-user-tie"></i>HR ও বেতন
    </a>
    <ul class="collapse list-unstyled" id="ngoHr" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.hr.employees') }}"><span><i class="fas fa-angle-double-right"></i>কর্মীবাহিনী</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.hr.attendance') }}"><span><i class="fas fa-angle-double-right"></i>হাজিরা</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.hr.salary_sheets') }}"><span><i class="fas fa-angle-double-right"></i>বেতন শিট</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.hr.leaves') }}"><span><i class="fas fa-angle-double-right"></i>ছুটি</span></a>
        </li>
    </ul>
</li>

<li>
    <a href="#ngoSystem" class="accordion-toggle wave-effect" data-toggle="collapse" aria-expanded="false">
        <i class="fas fa-cogs"></i>NGO সিস্টেম
    </a>
    <ul class="collapse list-unstyled" id="ngoSystem" data-parent="#accordion">
        <li>
            <a href="{{ route('ngo.settings.index') }}"><span><i class="fas fa-angle-double-right"></i>গ্লোবাল সেটিংস</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.settings.schemes') }}"><span><i class="fas fa-angle-double-right"></i>স্কিম/পণ্য সেটআপ</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.sms.index') }}"><span><i class="fas fa-angle-double-right"></i>এসএমএস</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.backup.index') }}"><span><i class="fas fa-angle-double-right"></i>ডাটাবেস ব্যাকআপ</span></a>
        </li>
        <li>
            <a href="{{ route('ngo.settings.audit_logs') }}"><span><i class="fas fa-angle-double-right"></i>অডিট লগ</span></a>
        </li>
    </ul>
</li>
