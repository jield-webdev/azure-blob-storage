<?php

namespace AzureOSS\Storage\Blob\Models;

class LeaseMode
{
    public const string ACQUIRE_ACTION = 'acquire';

    public const string RENEW_ACTION = 'renew';

    public const string RELEASE_ACTION = 'release';

    public const string BREAK_ACTION = 'break';

    public const string CHANGE_ACTION = 'change';
}
