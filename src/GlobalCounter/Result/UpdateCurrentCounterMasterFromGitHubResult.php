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
use Gs2\GlobalCounter\Model\CurrentCounterMaster;

/**
 * Result of updateCurrentCounterMasterFromGitHub: Update currently active Global Counter Model master data from GitHub
 *
 * @see https://docs.gs2.io/api_reference/global_counter/sdk/#updatecurrentcountermasterfromgithub
 */
class UpdateCurrentCounterMasterFromGitHubResult implements IResult {
    /** @var CurrentCounterMaster Updated master data of the currently active Global Counter Models */
    private $item;

    /** @return CurrentCounterMaster|null Updated master data of the currently active Global Counter Models */
	public function getItem(): ?CurrentCounterMaster {
		return $this->item;
	}

    /** @param CurrentCounterMaster|null $item Updated master data of the currently active Global Counter Models */
	public function setItem(?CurrentCounterMaster $item) {
		$this->item = $item;
	}

    /**
     * @param CurrentCounterMaster|null $item Updated master data of the currently active Global Counter Models
     * @return UpdateCurrentCounterMasterFromGitHubResult
     */
	public function withItem(?CurrentCounterMaster $item): UpdateCurrentCounterMasterFromGitHubResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?UpdateCurrentCounterMasterFromGitHubResult {
        if ($data === null) {
            return null;
        }
        return (new UpdateCurrentCounterMasterFromGitHubResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? CurrentCounterMaster::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}