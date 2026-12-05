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

namespace Gs2\Formation\Result;

use Gs2\Core\Model\IResult;
use Gs2\Formation\Model\Mold;
use Gs2\Formation\Model\SlotModel;
use Gs2\Formation\Model\FormModel;
use Gs2\Formation\Model\MoldModel;
use Gs2\Formation\Model\AcquireAction;

/**
 * Result of subMoldCapacityByUserId: Subtract capacity size by User ID
 *
 * @see https://docs.gs2.io/api_reference/formation/sdk/#submoldcapacitybyuserid
 */
class SubMoldCapacityByUserIdResult implements IResult {
    /** @var Mold Form Storage Area with updated capacities */
    private $item;
    /** @var MoldModel Form Storage Area */
    private $moldModel;
    /** @var array Acquire actions that revert this subtraction (adds back the subtracted capacity). Set only when the user ID is specified */
    private $revertAcquireActions;

    /** @return Mold|null Form Storage Area with updated capacities */
	public function getItem(): ?Mold {
		return $this->item;
	}

    /** @param Mold|null $item Form Storage Area with updated capacities */
	public function setItem(?Mold $item) {
		$this->item = $item;
	}

    /**
     * @param Mold|null $item Form Storage Area with updated capacities
     * @return SubMoldCapacityByUserIdResult
     */
	public function withItem(?Mold $item): SubMoldCapacityByUserIdResult {
		$this->item = $item;
		return $this;
	}

    /** @return MoldModel|null Form Storage Area */
	public function getMoldModel(): ?MoldModel {
		return $this->moldModel;
	}

    /** @param MoldModel|null $moldModel Form Storage Area */
	public function setMoldModel(?MoldModel $moldModel) {
		$this->moldModel = $moldModel;
	}

    /**
     * @param MoldModel|null $moldModel Form Storage Area
     * @return SubMoldCapacityByUserIdResult
     */
	public function withMoldModel(?MoldModel $moldModel): SubMoldCapacityByUserIdResult {
		$this->moldModel = $moldModel;
		return $this;
	}

    /** @return array|null Acquire actions that revert this subtraction (adds back the subtracted capacity). Set only when the user ID is specified */
	public function getRevertAcquireActions(): ?array {
		return $this->revertAcquireActions;
	}

    /** @param array|null $revertAcquireActions Acquire actions that revert this subtraction (adds back the subtracted capacity). Set only when the user ID is specified */
	public function setRevertAcquireActions(?array $revertAcquireActions) {
		$this->revertAcquireActions = $revertAcquireActions;
	}

    /**
     * @param array|null $revertAcquireActions Acquire actions that revert this subtraction (adds back the subtracted capacity). Set only when the user ID is specified
     * @return SubMoldCapacityByUserIdResult
     */
	public function withRevertAcquireActions(?array $revertAcquireActions): SubMoldCapacityByUserIdResult {
		$this->revertAcquireActions = $revertAcquireActions;
		return $this;
	}

    public static function fromJson(?array $data): ?SubMoldCapacityByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new SubMoldCapacityByUserIdResult())
            ->withItem(array_key_exists('item', $data) && $data['item'] !== null ? Mold::fromJson($data['item']) : null)
            ->withMoldModel(array_key_exists('moldModel', $data) && $data['moldModel'] !== null ? MoldModel::fromJson($data['moldModel']) : null)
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
            "moldModel" => $this->getMoldModel() !== null ? $this->getMoldModel()->toJson() : null,
            "revertAcquireActions" => $this->getRevertAcquireActions() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getRevertAcquireActions()
            ),
        );
    }
}