<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Legacy newsletter sending freeze (D-310, D-312; COM-04)
    |--------------------------------------------------------------------------
    |
    | While true, the legacy Newsletter sends NO newsletter publication: a send
    | is refused (the draft is kept) and queued or in-progress campaigns stop
    | (unsent recipients stay "pending"). Unsubscribe, bounces and all other
    | email are unaffected.
    |
    | FROZEN BY DEFAULT. Set NEWSLETTER_LEGACY_SENDING_FROZEN=false only after
    | the Principal has explicitly authorised resuming legacy sending.
    |
    */

    'legacy_sending_frozen' => (bool) env('NEWSLETTER_LEGACY_SENDING_FROZEN', true),

];
