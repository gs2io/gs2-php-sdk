<?php
/*
 * Copyright 2016 Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Gs2\Inbox\Result;

use Gs2\Core\Model\IResult;
use Gs2\Inbox\Model\AcquireAction;
use Gs2\Inbox\Model\Message;

/**
 * Result of closeByStampSheet: Return a message to the unread state as an acquire action
 *
 * @see https://docs.gs2.io/api_reference/inbox/stamp_sheet/#gs2inboxclosemessagebyuserid
 */
class CloseByStampSheetResult implements IResult {
    /** @var Message Message */
    private $item;

    /** @return Message|null Message */
	public function getItem(): ?Message {
		return $this->item;
	}

    /** @param Message|null $item Message */
	public function setItem(?Message $item) {
		$this->item = $item;
	}

    /**
     * @param Message|null $item Message
     * @return CloseByStampSheetResult
     */
	public function withItem(?Message $item): CloseByStampSheetResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?CloseByStampSheetResult {
        if ($data === null) {
            return null;
        }
        return (new CloseByStampSheetResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Message::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}