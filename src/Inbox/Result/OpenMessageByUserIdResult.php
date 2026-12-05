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
 * Result of openMessageByUserId: Mark Message as Opened by User ID
 *
 * @see https://docs.gs2.io/api_reference/inbox/sdk/#openmessagebyuserid
 */
class OpenMessageByUserIdResult implements IResult {
    /** @var Message Message */
    private $item;
    /** @var array Acquire actions that revert this opening (returns the message to the unread state; when the namespace deletes messages automatically on reading, restores the message unread). Set only when the user ID is specified */
    private $revertAcquireActions;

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
     * @return OpenMessageByUserIdResult
     */
	public function withItem(?Message $item): OpenMessageByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this opening (returns the message to the unread state; when the namespace deletes messages automatically on reading, restores the message unread). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this opening (returns the message to the unread state; when the namespace deletes messages automatically on reading, restores the message unread). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this opening (returns the message to the unread state; when the namespace deletes messages automatically on reading, restores the message unread). Set only when the user ID is specified
     * @return OpenMessageByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): OpenMessageByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?OpenMessageByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new OpenMessageByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Message::fromJson($data['item']) : null)
            ->withRevertAcquireActions(!array_key_exists('revertAcquireActions', $data) || $data['revertAcquireActions'] === null ? null : array_map(
                function ($item) {
                    return AcquireAction::fromJson($item);
                },
                $data['revertAcquireActions']
            ));
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}