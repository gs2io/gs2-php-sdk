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

namespace Gs2\GlobalCounter\Result;

use Gs2\Core\Model\IResult;
use Gs2\GlobalCounter\Model\AcquireAction;
use Gs2\GlobalCounter\Model\CounterReward;
use Gs2\GlobalCounter\Model\CounterModelMaster;

/**
 * Result of deleteCounterModelMaster: Delete Global Counter Model Master
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#deletecountermodelmaster
 */
class DeleteCounterModelMasterResult implements IResult {
    /** @var CounterModelMaster Global Counter Model Master deleted */
    private $item;

    /** @return CounterModelMaster|null Global Counter Model Master deleted */
	public function getItem(): ?CounterModelMaster {
		return $this->item;
	}

    /** @param CounterModelMaster|null $item Global Counter Model Master deleted */
	public function setItem(?CounterModelMaster $item) {
		$this->item = $item;
	}

    /**
     * @param CounterModelMaster|null $item Global Counter Model Master deleted
     * @return DeleteCounterModelMasterResult
     */
	public function withItem(?CounterModelMaster $item): DeleteCounterModelMasterResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteCounterModelMasterResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteCounterModelMasterResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? CounterModelMaster::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}