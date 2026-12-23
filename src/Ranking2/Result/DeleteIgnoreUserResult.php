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

namespace Gs2\Ranking2\Result;

use Gs2\Core\Model\IResult;
use Gs2\Ranking2\Model\IgnoreUser;

/**
 * Result of deleteIgnoreUser: Delete Ignore User
 *
 * @see https://docs.gs2.io/api_reference/ranking2/sdk/#deleteignoreuser
 */
class DeleteIgnoreUserResult implements IResult {
    /** @var IgnoreUser Ignore User deleted */
    private $item;

    /** @return IgnoreUser|null Ignore User deleted */
	public function getItem(): ?IgnoreUser {
		return $this->item;
	}

    /** @param IgnoreUser|null $item Ignore User deleted */
	public function setItem(?IgnoreUser $item) {
		$this->item = $item;
	}

    /**
     * @param IgnoreUser|null $item Ignore User deleted
     * @return DeleteIgnoreUserResult
     */
	public function withItem(?IgnoreUser $item): DeleteIgnoreUserResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteIgnoreUserResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteIgnoreUserResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? IgnoreUser::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}