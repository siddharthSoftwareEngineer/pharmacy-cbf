<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('pharmacy:check-compliance-alerts')->dailyAt('08:30');
