<?php
if (current_user()) audit('logout');
logout_user();
session_start();
flash('success', 'You have been logged out.');
redirect('/');
