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

namespace Gs2\SerialKey\Result;

use Gs2\Core\Model\IResult;
use Gs2\SerialKey\Model\AcquireAction;
use Gs2\SerialKey\Model\CampaignModelMaster;

/**
 * Result of deleteCampaignModelMaster: Delete Campaign Model Master
 *
 * @see https://docs.gs2.io/api_reference/serial_key/sdk/#deletecampaignmodelmaster
 */
class DeleteCampaignModelMasterResult implements IResult {
    /** @var CampaignModelMaster Campaign Model Master deleted */
    private $item;

    /** @return CampaignModelMaster|null Campaign Model Master deleted */
	public function getItem(): ?CampaignModelMaster {
		return $this->item;
	}

    /** @param CampaignModelMaster|null $item Campaign Model Master deleted */
	public function setItem(?CampaignModelMaster $item) {
		$this->item = $item;
	}

    /**
     * @param CampaignModelMaster|null $item Campaign Model Master deleted
     * @return DeleteCampaignModelMasterResult
     */
	public function withItem(?CampaignModelMaster $item): DeleteCampaignModelMasterResult {
		$this->item = $item;
		return $this;
	}

    public static function fromJson(?array $data): ?DeleteCampaignModelMasterResult {
        if ($data === null) {
            return null;
        }
        return (new DeleteCampaignModelMasterResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? CampaignModelMaster::fromJson($data['item']) : null);
    }

    public function toJson(): array {
        return array(
            "item" => $this->getItem() !== null ? $this->getItem()->toJson() : null,
        );
    }
}