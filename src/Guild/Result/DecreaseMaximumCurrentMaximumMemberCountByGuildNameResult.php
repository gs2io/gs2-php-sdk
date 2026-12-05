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

namespace Gs2\Guild\Result;

use Gs2\Core\Model\IResult;
use Gs2\Guild\Model\RoleModel;
use Gs2\Guild\Model\Member;
use Gs2\Guild\Model\Guild;
use Gs2\Guild\Model\AcquireAction;

/**
 * Result of decreaseMaximumCurrentMaximumMemberCountByGuildName: Decrease the maximum number of members by specifying a Guild name
 *
 * @see https://docs.gs2.io/api_reference/guild/sdk/#decreasemaximumcurrentmaximummembercountbyguildname
 */
class DecreaseMaximumCurrentMaximumMemberCountByGuildNameResult implements IResult {
    /** @var Guild Guild updated */
    private $item;
    /** @var array Acquire actions that revert this decrease (increases the maximum member count by the same value). Set only when the guild name is specified */
    private $revertAcquireActions;

    /** @return Guild|null Guild updated */
	public function getItem(): ?Guild {
		return $this->item;
	}

    /** @param Guild|null $item Guild updated */
	public function setItem(?Guild $item) {
		$this->item = $item;
	}

    /**
     * @param Guild|null $item Guild updated
     * @return DecreaseMaximumCurrentMaximumMemberCountByGuildNameResult
     */
	public function withItem(?Guild $item): DecreaseMaximumCurrentMaximumMemberCountByGuildNameResult {
		$this->item = $item;
		return $this;
	}

    /** @return array|null Acquire actions that revert this decrease (increases the maximum member count by the same value). Set only when the guild name is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this decrease (increases the maximum member count by the same value). Set only when the guild name is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this decrease (increases the maximum member count by the same value). Set only when the guild name is specified
     * @return DecreaseMaximumCurrentMaximumMemberCountByGuildNameResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): DecreaseMaximumCurrentMaximumMemberCountByGuildNameResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?DecreaseMaximumCurrentMaximumMemberCountByGuildNameResult {
        if ($data === null) {
            return null;
        }
        return (new DecreaseMaximumCurrentMaximumMemberCountByGuildNameResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Guild::fromJson($data['item']) : null)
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