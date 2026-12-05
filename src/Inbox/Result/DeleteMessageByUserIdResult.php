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
 * Result of deleteMessageByUserId: Delete message by User ID
 *
 * @see https://docs.gs2.io/api_reference/inbox/sdk/#deletemessagebyuserid
 */
class DeleteMessageByUserIdResult implements IResult {
    /** @var Message Message deleted */
    private $item;
    /** @var array Acquire actions that revert this deletion (restores the message as it was, with the same name and read status). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Message|null Message deleted */
	public function getItem(): ?Message {
		return $this->item;
	}

    /** @param Message|null $item Message deleted */
	public function setItem(?Message $item) {
		$this->item = $item;
	}

    /**
     * @param Message|null $item Message deleted
     * @return DeleteMessageByUserIdResult
     */
	public function withItem(?Message $item): DeleteMessageByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this deletion (restores the message as it was, with the same name and read status). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this deletion (restores the message as it was, with the same name and read status). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this deletion (restores the message as it was, with the same name and read status). Set only when the user ID is specified
     * @return DeleteMessageByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DeleteMessageByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteMessageByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteMessageByUserIdResult())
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