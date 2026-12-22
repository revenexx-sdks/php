<?php

namespace Revenexx;

/**
 * The default of an optional field that may also be null. A field left at this
 * value is not sent, so the API keeps what it has; null is sent and clears it.
 */
enum Omitted
{
    case Value;
}
