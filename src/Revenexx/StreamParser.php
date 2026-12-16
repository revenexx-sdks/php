<?php

namespace Revenexx;

/**
 * Parses a streamed response chunk by chunk as it arrives: Server-Sent
 * Events (`sse`, each item an array with `data` and, when sent, `event`,
 * `id` and `retry`) or one JSON value per line (`jsonl`, also NDJSON and
 * JSON text sequences).
 */
class StreamParser
{
    /** The body of an error response, collected whole. */
    public ?string $error = null;

    private string $buffer = '';

    /** @var array<int, mixed> */
    private array $items = [];

    /** @var array<string, string|int> */
    private array $event = [];

    /** @var array<int, string> */
    private array $data = [];

    private bool $pending = false;

    /** @var callable|null */
    private $onItem;

    public function __construct(private string $format, ?callable $onItem = null)
    {
        $this->onItem = $onItem;
    }

    public function write(string $chunk, bool $isError = false): void
    {
        if ($isError) {
            $this->error = ($this->error ?? '') . $chunk;
            return;
        }
        $this->buffer .= $chunk;
        while (\preg_match('/\r\n|\r|\n/', $this->buffer, $match, PREG_OFFSET_CAPTURE) === 1) {
            [$break, $offset] = $match[0];
            // A trailing CR may be the first half of a CRLF.
            if ($break === "\r" && $offset === \strlen($this->buffer) - 1) {
                break;
            }
            $line = \substr($this->buffer, 0, $offset);
            $this->buffer = \substr($this->buffer, $offset + \strlen($break));
            $this->line($line);
        }
    }

    /**
     * Ends the stream: the last item, then the list of every item (empty
     * when they went to the callback).
     *
     * @return array<int, mixed>
     */
    public function finish(): array
    {
        if ($this->buffer !== '') {
            $this->line(\rtrim($this->buffer, "\r"));
            $this->buffer = '';
        }
        $this->line('');

        return $this->items;
    }

    private function line(string $text): void
    {
        if ($this->format === 'jsonl') {
            $item = \trim(\str_replace("\x1e", '', $text));
            if ($item !== '') {
                $this->emit(\json_decode($item, true, 512, JSON_BIGINT_AS_STRING));
            }
            return;
        }
        if ($text === '') {
            if ($this->pending) {
                $this->emit($this->event + ['data' => \implode("\n", $this->data)]);
            }
            $this->event = [];
            $this->data = [];
            $this->pending = false;
            return;
        }
        if (\str_starts_with($text, ':')) {
            return;
        }
        $colon = \strpos($text, ':');
        $field = $colon === false ? $text : \substr($text, 0, $colon);
        $value = $colon === false ? '' : (string) \preg_replace('/^ /', '', \substr($text, $colon + 1));
        if ($field === 'data') {
            $this->data[] = $value;
            $this->pending = true;
        } elseif ($field === 'event' || $field === 'id') {
            $this->event[$field] = $value;
            $this->pending = true;
        } elseif ($field === 'retry' && \ctype_digit($value)) {
            $this->event['retry'] = (int) $value;
        }
    }

    private function emit(mixed $item): void
    {
        if ($this->onItem !== null) {
            ($this->onItem)($item);
            return;
        }
        $this->items[] = $item;
    }
}
