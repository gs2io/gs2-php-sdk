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

namespace Gs2\SeasonRating\Result;

use Gs2\Core\Model\IResult;
use Gs2\SeasonRating\Model\TransactionSetting;
use Gs2\SeasonRating\Model\TransactionSettingV2;
use Gs2\SeasonRating\Model\MobileNotificationMessage;
use Gs2\SeasonRating\Model\NotificationSetting;
use Gs2\SeasonRating\Model\LogSetting;
use Gs2\SeasonRating\Model\Namespace_;

/**
 * Result of deleteNamespace: Delete Namespace
 *
 * @see https://docs.gs2.io/api_reference/season_rating/sdk/#deletenamespace
 */
class DeleteNamespaceResult implements IResult {
    /** @var Namespace_ Deleted Namespace */
    private $item;

    /** @return Namespace_|null Deleted Namespace */
	public function getItem(): ?Namespace_ {
		return $this->item;
	}

    /** @param Namespace_|null $item Deleted Namespace */
	public function setItem(?Namespace_ $item) {
		$this->item = $item;
	}

    /**
     * @param Namespace_|null $item Deleted Namespace
     * @return DeleteNamespaceResult
     */
	public function withItem(?Namespace_ $item): DeleteNamespaceResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteNamespaceResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteNamespaceResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Namespace_::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}