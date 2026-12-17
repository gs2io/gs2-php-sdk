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

namespace Gs2\Version\Result;

use Gs2\Core\Model\IResult;
use Gs2\Version\Model\MaintenanceModel;

/**
 * Result of getMaintenanceModel: Get Maintenance Model
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#getmaintenancemodel
 */
class GetMaintenanceModelResult implements IResult {
    /** @var MaintenanceModel Maintenance Model */
    private $item;

    /** @return MaintenanceModel|null Maintenance Model */
	public function getItem(): ?MaintenanceModel {
		return $this->item;
	}

    /** @param MaintenanceModel|null $item Maintenance Model */
	public function setItem(?MaintenanceModel $item) {
		$this->item = $item;
	}

    /**
     * @param MaintenanceModel|null $item Maintenance Model
     * @return GetMaintenanceModelResult
     */
	public function withItem(?MaintenanceModel $item): GetMaintenanceModelResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?GetMaintenanceModelResult {
        if ($data === null) {
            return null;
        }
        return (new GetMaintenanceModelResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? MaintenanceModel::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}